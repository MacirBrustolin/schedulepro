<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class RegisterCompanyData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $company_name,
        public ?string $company_email = null,
        public ?string $phone = null,
    ) {}
}
