<?php

namespace App\Support\Database;

use Illuminate\Database\QueryException;

final class ExclusionViolation
{
    public static function isAppointmentOverlap(QueryException $exception): bool
    {
        $sqlState = $exception->errorInfo[0] ?? (string) $exception->getCode();

        return $sqlState === '23P01'
            || str_contains($exception->getMessage(), 'appointments_no_employee_overlap');
    }
}
