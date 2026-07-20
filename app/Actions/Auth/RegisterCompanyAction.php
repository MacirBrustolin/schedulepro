<?php

namespace App\Actions\Auth;

use App\DTO\RegisterCompanyData;
use App\Enums\Role;
use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegisterCompanyAction
{
    /**
     * @return array{user: User, company: Company, token: string}
     */
    public function execute(RegisterCompanyData $data): array
    {
        return DB::transaction(function () use ($data) {
            $company = Company::query()->create([
                'name' => $data->company_name,
                'slug' => Str::slug($data->company_name).'-'.Str::lower(Str::random(6)),
                'email' => $data->company_email ?? $data->email,
                'phone' => $data->phone,
                'timezone' => 'America/Sao_Paulo',
                'is_active' => true,
            ]);

            $user = User::query()->create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => $data->password,
                'phone' => $data->phone,
                'role' => Role::Owner,
                'company_id' => $company->id,
                'email_verified_at' => null,
            ]);

            Employee::query()->create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'title' => 'Proprietário',
                'is_active' => true,
            ]);

            $token = $user->createToken('api')->plainTextToken;

            return compact('user', 'company', 'token');
        });
    }
}
