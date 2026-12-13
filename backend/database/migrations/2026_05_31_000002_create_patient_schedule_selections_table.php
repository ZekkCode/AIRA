<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patient_schedule_selections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_schedule_id')->constrained('doctor_schedules')->cascadeOnDelete();
            $table->date('appointment_date');
            $table->unsignedSmallInteger('queue_estimate')->nullable();
            $table->enum('status', ['booked', 'cancelled', 'done'])->default('booked');
            $table->timestamps();

            $table->unique(['patient_id', 'doctor_schedule_id', 'appointment_date'], 'uq_patient_schedule_once');
            $table->index(['doctor_schedule_id', 'appointment_date', 'status'], 'idx_schedule_date_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_schedule_selections');
    }
};

