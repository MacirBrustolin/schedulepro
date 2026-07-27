<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->index(
                ['employee_id', 'starts_at', 'ends_at'],
                'appointments_employee_time_range_idx'
            );
            $table->index(
                ['company_id', 'status', 'starts_at'],
                'appointments_company_status_starts_idx'
            );
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['company_id', 'created_at'], 'audit_logs_company_created_idx');
        });

        Schema::table('schedule_blocks', function (Blueprint $table) {
            $table->index(
                ['company_id', 'employee_id', 'starts_at'],
                'schedule_blocks_company_employee_starts_idx'
            );
        });

        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(<<<'SQL'
            ALTER TABLE schedule_blocks
                ALTER COLUMN starts_at TYPE timestamptz USING starts_at AT TIME ZONE 'UTC',
                ALTER COLUMN ends_at TYPE timestamptz USING ends_at AT TIME ZONE 'UTC'
        SQL);

        DB::statement(<<<'SQL'
            ALTER TABLE appointments
                ALTER COLUMN cancelled_at TYPE timestamptz USING cancelled_at AT TIME ZONE 'UTC',
                ALTER COLUMN reminder_sent_at TYPE timestamptz USING reminder_sent_at AT TIME ZONE 'UTC'
        SQL);
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('appointments_employee_time_range_idx');
            $table->dropIndex('appointments_company_status_starts_idx');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_company_created_idx');
        });

        Schema::table('schedule_blocks', function (Blueprint $table) {
            $table->dropIndex('schedule_blocks_company_employee_starts_idx');
        });

        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement(<<<'SQL'
            ALTER TABLE schedule_blocks
                ALTER COLUMN starts_at TYPE timestamp WITHOUT TIME ZONE,
                ALTER COLUMN ends_at TYPE timestamp WITHOUT TIME ZONE
        SQL);

        DB::statement(<<<'SQL'
            ALTER TABLE appointments
                ALTER COLUMN cancelled_at TYPE timestamp WITHOUT TIME ZONE,
                ALTER COLUMN reminder_sent_at TYPE timestamp WITHOUT TIME ZONE
        SQL);
    }
};
