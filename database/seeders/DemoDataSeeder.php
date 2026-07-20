<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\Role;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkingHour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->create([
            'name' => 'Barbearia Demo',
            'slug' => 'barbearia-demo',
            'email' => 'contato@barbearia-demo.test',
            'phone' => '(11) 4000-0000',
            'timezone' => 'America/Sao_Paulo',
            'is_active' => true,
        ]);

        $owner = User::query()->create([
            'name' => 'Owner Demo',
            'email' => 'owner@schedulepro.test',
            'password' => Hash::make('password'),
            'role' => Role::Owner,
            'company_id' => $company->id,
            'email_verified_at' => now(),
        ]);

        $ownerEmployee = Employee::query()->create([
            'company_id' => $company->id,
            'user_id' => $owner->id,
            'title' => 'Proprietário',
            'color' => '#0EA5E9',
            'is_active' => true,
        ]);

        $employees = collect([$ownerEmployee]);

        foreach ([['Ana Silva', 'ana@schedulepro.test'], ['Bruno Costa', 'bruno@schedulepro.test']] as [$name, $email]) {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => Role::Employee,
                'company_id' => $company->id,
                'email_verified_at' => now(),
            ]);

            $employees->push(Employee::query()->create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'title' => 'Barbeiro',
                'color' => '#'.substr(md5($email), 0, 6),
                'is_active' => true,
            ]));
        }

        foreach ($employees as $employee) {
            foreach (range(1, 5) as $day) {
                WorkingHour::query()->create([
                    'employee_id' => $employee->id,
                    'day_of_week' => $day,
                    'start_time' => '09:00',
                    'end_time' => '18:00',
                    'is_active' => true,
                ]);
            }
        }

        $services = collect([
            ['Corte', 30, 45.00, '#10B981'],
            ['Barba', 20, 30.00, '#F59E0B'],
            ['Combo Corte + Barba', 50, 70.00, '#8B5CF6'],
        ])->map(fn ($s) => Service::query()->create([
            'company_id' => $company->id,
            'name' => $s[0],
            'description' => $s[0].' profissional',
            'duration_minutes' => $s[1],
            'price' => $s[2],
            'color' => $s[3],
            'category' => 'Beleza',
            'is_active' => true,
        ]));

        foreach ($employees as $employee) {
            $employee->services()->sync($services->pluck('id'));
        }

        $clients = collect(range(1, 5))->map(fn ($i) => Client::query()->create([
            'company_id' => $company->id,
            'name' => "Cliente {$i}",
            'email' => "cliente{$i}@example.test",
            'phone' => '(11) 9'.str_pad((string) $i, 8, '0', STR_PAD_LEFT),
        ]));

        $start = now()->next('Monday')->setTime(10, 0);

        foreach ($clients->take(3) as $index => $client) {
            $service = $services[$index % $services->count()];
            $employee = $employees[$index % $employees->count()];
            $startsAt = $start->copy()->addDays($index)->setTime(10 + $index, 0);

            Appointment::query()->create([
                'uuid' => (string) Str::uuid(),
                'company_id' => $company->id,
                'client_id' => $client->id,
                'employee_id' => $employee->id,
                'service_id' => $service->id,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addMinutes($service->duration_minutes),
                'status' => $index === 0 ? AppointmentStatus::Confirmed : AppointmentStatus::Scheduled,
                'price' => $service->price,
            ]);
        }
    }
}
