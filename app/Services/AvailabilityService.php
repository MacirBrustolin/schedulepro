<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\ScheduleBlock;
use App\Models\Service;
use App\Models\WorkingHour;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class AvailabilityService
{
    /**
     * @return list<array{starts_at: string, ends_at: string}>
     */
    public function slots(int $employeeId, Service $service, CarbonInterface $date): array
    {
        $cacheKey = sprintf('availability:%d:%d:%s', $employeeId, $service->id, $date->toDateString());

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($employeeId, $service, $date) {
            $employee = Employee::query()->with('workingHours')->findOrFail($employeeId);

            $dayOfWeek = (int) $date->dayOfWeek;
            $workingHours = $employee->workingHours
                ->filter(function ($wh) use ($dayOfWeek) {
                    $value = $wh->day_of_week instanceof \BackedEnum
                        ? $wh->day_of_week->value
                        : (int) $wh->day_of_week;

                    return $value === $dayOfWeek && $wh->is_active;
                });

            if ($workingHours->isEmpty()) {
                return [];
            }

            $companyId = $employee->company_id;

            if ($this->isHoliday($companyId, $employeeId, $date)) {
                return [];
            }

            $appointments = Appointment::query()
                ->where('employee_id', $employeeId)
                ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
                ->whereDate('starts_at', $date->toDateString())
                ->get(['starts_at', 'ends_at']);

            $blocks = ScheduleBlock::query()
                ->where('company_id', $companyId)
                ->where(function ($q) use ($employeeId) {
                    $q->whereNull('employee_id')->orWhere('employee_id', $employeeId);
                })
                ->where('starts_at', '<', $date->copy()->endOfDay())
                ->where('ends_at', '>', $date->copy()->startOfDay())
                ->get(['starts_at', 'ends_at']);

            $duration = (int) $service->duration_minutes;
            $slots = [];

            foreach ($workingHours as $wh) {
                /** @var WorkingHour $wh */
                $cursor = Carbon::parse($date->toDateString().' '.(\is_string($wh->start_time) ? $wh->start_time : $wh->start_time->format('H:i')));
                $end = Carbon::parse($date->toDateString().' '.(\is_string($wh->end_time) ? $wh->end_time : $wh->end_time->format('H:i')));

                while ($cursor->copy()->addMinutes($duration)->lte($end)) {
                    $slotStart = $cursor->copy();
                    $slotEnd = $cursor->copy()->addMinutes($duration);

                    if ($slotStart->lt(now())) {
                        $cursor->addMinutes($duration);
                        continue;
                    }

                    if (! $this->overlapsAny($slotStart, $slotEnd, $appointments) &&
                        ! $this->overlapsAny($slotStart, $slotEnd, $blocks)) {
                        $slots[] = [
                            'starts_at' => $slotStart->toIso8601String(),
                            'ends_at' => $slotEnd->toIso8601String(),
                        ];
                    }

                    $cursor->addMinutes($duration);
                }
            }

            return $slots;
        });
    }

    public function isSlotAvailable(int $employeeId, Service $service, CarbonInterface $startsAt): bool
    {
        $slots = $this->slots($employeeId, $service, $startsAt);

        foreach ($slots as $slot) {
            if (Carbon::parse($slot['starts_at'])->equalTo($startsAt)) {
                return true;
            }
        }

        // Fallback: check working hours + conflicts without requiring exact cache match
        $employee = Employee::query()->with('workingHours')->findOrFail($employeeId);
        $dayOfWeek = (int) $startsAt->dayOfWeek;
        $wh = $employee->workingHours
            ->filter(function ($hour) use ($dayOfWeek) {
                $value = $hour->day_of_week instanceof \BackedEnum
                    ? $hour->day_of_week->value
                    : (int) $hour->day_of_week;

                return $value === $dayOfWeek && $hour->is_active;
            })
            ->first(function (WorkingHour $hour) use ($startsAt, $service) {
                $start = Carbon::parse($startsAt->toDateString().' '.(\is_string($hour->start_time) ? $hour->start_time : $hour->start_time->format('H:i')));
                $end = Carbon::parse($startsAt->toDateString().' '.(\is_string($hour->end_time) ? $hour->end_time : $hour->end_time->format('H:i')));
                $slotEnd = $startsAt->copy()->addMinutes($service->duration_minutes);

                return $startsAt->gte($start) && $slotEnd->lte($end);
            });

        if (! $wh) {
            return false;
        }

        $endsAt = $startsAt->copy()->addMinutes($service->duration_minutes);

        $hasAppointment = Appointment::query()
            ->where('employee_id', $employeeId)
            ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();

        if ($hasAppointment) {
            return false;
        }

        return ! ScheduleBlock::query()
            ->where('company_id', $employee->company_id)
            ->where(function ($q) use ($employeeId) {
                $q->whereNull('employee_id')->orWhere('employee_id', $employeeId);
            })
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->exists();
    }

    private function isHoliday(int $companyId, int $employeeId, CarbonInterface $date): bool
    {
        return Holiday::query()
            ->where('company_id', $companyId)
            ->where(function ($q) use ($employeeId) {
                $q->whereNull('employee_id')->orWhere('employee_id', $employeeId);
            })
            ->where(function ($q) use ($date) {
                $q->whereDate('date', $date->toDateString())
                    ->orWhere(function ($q2) use ($date) {
                        $q2->where('is_recurring', true)
                            ->whereMonth('date', $date->month)
                            ->whereDay('date', $date->day);
                    });
            })
            ->exists();
    }

    /**
     * @param  Collection<int, mixed>  $items
     */
    private function overlapsAny(CarbonInterface $start, CarbonInterface $end, Collection $items): bool
    {
        foreach ($items as $item) {
            if ($start->lt($item->ends_at) && $end->gt($item->starts_at)) {
                return true;
            }
        }

        return false;
    }
}
