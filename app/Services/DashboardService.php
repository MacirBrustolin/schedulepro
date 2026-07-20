<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function summary(int $companyId): array
    {
        return Cache::remember("dashboard:{$companyId}", now()->addMinutes(2), function () use ($companyId) {
            $today = now()->toDateString();
            $weekStart = now()->startOfWeek()->toDateTimeString();
            $weekEnd = now()->endOfWeek()->toDateTimeString();

            $todayCount = Appointment::query()
                ->forCompany($companyId)
                ->whereDate('starts_at', $today)
                ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
                ->count();

            $weekCount = Appointment::query()
                ->forCompany($companyId)
                ->whereBetween('starts_at', [$weekStart, $weekEnd])
                ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
                ->count();

            $revenue = Appointment::query()
                ->forCompany($companyId)
                ->where('status', AppointmentStatus::Completed->value)
                ->whereBetween('starts_at', [$weekStart, $weekEnd])
                ->sum('price');

            $topServices = Appointment::query()
                ->forCompany($companyId)
                ->select('service_id', DB::raw('count(*) as total'))
                ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
                ->whereBetween('starts_at', [$weekStart, $weekEnd])
                ->groupBy('service_id')
                ->orderByDesc('total')
                ->with('service:id,name,color')
                ->limit(5)
                ->get()
                ->map(fn ($row) => [
                    'service_id' => $row->service_id,
                    'name' => $row->service?->name,
                    'color' => $row->service?->color,
                    'total' => (int) $row->total,
                ]);

            $topEmployee = Appointment::query()
                ->forCompany($companyId)
                ->select('employee_id', DB::raw('count(*) as total'))
                ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
                ->whereBetween('starts_at', [$weekStart, $weekEnd])
                ->groupBy('employee_id')
                ->orderByDesc('total')
                ->with('employee.user:id,name')
                ->first();

            return [
                'today' => $todayCount,
                'this_week' => $weekCount,
                'revenue' => (float) $revenue,
                'top_services' => $topServices,
                'top_employee' => $topEmployee ? [
                    'employee_id' => $topEmployee->employee_id,
                    'name' => $topEmployee->employee?->user?->name,
                    'total' => (int) $topEmployee->total,
                ] : null,
            ];
        });
    }
}
