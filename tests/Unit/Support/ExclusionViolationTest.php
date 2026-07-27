<?php

use App\Support\Database\ExclusionViolation;
use Illuminate\Database\QueryException;

it('detects postgresql appointment overlap exclusion violations', function () {
    $exception = new QueryException(
        'pgsql',
        'INSERT INTO appointments ...',
        [],
        new \PDOException('duplicate key value violates exclusion constraint "appointments_no_employee_overlap"', '23P01'),
    );

    expect(ExclusionViolation::isAppointmentOverlap($exception))->toBeTrue();
});

it('ignores unrelated database exceptions', function () {
    $exception = new QueryException(
        'pgsql',
        'INSERT INTO appointments ...',
        [],
        new \PDOException('duplicate key value violates unique constraint', '23505'),
    );

    expect(ExclusionViolation::isAppointmentOverlap($exception))->toBeFalse();
});
