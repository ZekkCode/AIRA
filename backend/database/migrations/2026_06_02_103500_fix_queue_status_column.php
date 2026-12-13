<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE patient_schedule_selections
                MODIFY COLUMN status ENUM('registered','booked','called','in_progress','done','cancelled','skipped')
                NOT NULL DEFAULT 'registered'
            ");

            return;
        }

        if (DB::getDriverName() !== 'sqlite') {
            return;
        }

        DB::statement('PRAGMA foreign_keys = OFF');

        foreach ([
            'patient_schedule_selections_qr_token_unique',
            'uq_patient_schedule_once',
            'uq_schedule_date_queue_number',
            'idx_schedule_date_status',
        ] as $indexName) {
            DB::statement("DROP INDEX IF EXISTS {$indexName}");
        }

        Schema::rename('patient_schedule_selections', 'patient_schedule_selections_legacy');
        Schema::dropIfExists('patient_schedule_selections');

        Schema::create('patient_schedule_selections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_schedule_id')->constrained('doctor_schedules')->cascadeOnDelete();
            $table->date('appointment_date');
            $table->unsignedSmallInteger('queue_estimate')->nullable();
            $table->boolean('is_priority')->default(false);
            $table->string('priority_note', 255)->nullable();
            $table->string('registration_channel', 20)->default('online');
            $table->string('qr_token', 80)->nullable()->unique();
            $table->timestamp('qr_issued_at')->nullable();
            $table->timestamp('qr_verified_at')->nullable();
            $table->string('status', 20)->default('registered');
            $table->timestamp('called_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->unique(['patient_id', 'doctor_schedule_id', 'appointment_date'], 'uq_pss_patient_schedule_once');
            $table->index(['doctor_schedule_id', 'appointment_date', 'status'], 'idx_pss_schedule_date_status');
        });

        $legacyColumns = Schema::getColumnListing('patient_schedule_selections_legacy');
        $targetColumns = Schema::getColumnListing('patient_schedule_selections');
        $sharedColumns = array_values(array_intersect($legacyColumns, $targetColumns));

        if ($sharedColumns !== []) {
            $columnList = implode(', ', $sharedColumns);
            DB::statement("INSERT INTO patient_schedule_selections ({$columnList}) SELECT {$columnList} FROM patient_schedule_selections_legacy");
        }

        Schema::dropIfExists('patient_schedule_selections_legacy');
        DB::statement('PRAGMA foreign_keys = ON');
    }

    public function down(): void
    {
        //
    }
};
