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
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('poli_id')->constrained('polis')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week')->comment('0=Minggu .. 6=Sabtu');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('default_quota')->default(30);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['doctor_id', 'poli_id', 'day_of_week', 'start_time'], 'uq_schedule_conflict');
            $table->index(['poli_id', 'day_of_week', 'is_active'], 'idx_schedule_lookup');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};

