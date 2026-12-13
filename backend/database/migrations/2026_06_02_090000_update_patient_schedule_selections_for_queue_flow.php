<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->timestamp('called_at')->nullable()->after('status');
            $table->timestamp('started_at')->nullable()->after('called_at');
            $table->timestamp('finished_at')->nullable()->after('started_at');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE patient_schedule_selections
                MODIFY COLUMN status ENUM('booked','called','in_progress','done','cancelled','skipped')
                NOT NULL DEFAULT 'booked'
            ");
        }

        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->unique(
                ['doctor_schedule_id', 'appointment_date', 'queue_estimate'],
                'uq_schedule_date_queue_number'
            );
        });
    }

    public function down(): void
    {
        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->dropUnique('uq_schedule_date_queue_number');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE patient_schedule_selections
                MODIFY COLUMN status ENUM('booked','cancelled','done')
                NOT NULL DEFAULT 'booked'
            ");
        }

        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->dropColumn(['called_at', 'started_at', 'finished_at']);
        });
    }
};
