<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;

final class BelongsToCompany implements ValidationRule
{
    public function __construct(
        private readonly string $table,
        private readonly ?int $companyId = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $companyId = $this->companyId ?? auth()->user()?->company_id;

        if ($companyId === null) {
            $fail('The selected :attribute is invalid.');

            return;
        }

        $exists = DB::table($this->table)
            ->where('id', $value)
            ->where('company_id', $companyId)
            ->whereNull('deleted_at')
            ->exists();

        if (! $exists) {
            $fail('The selected :attribute is invalid.');
        }
    }
}
