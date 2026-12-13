<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->string('patient_type', 10)->default('umum')->after('registration_channel');
        });
    }

    public function down(): void
    {
        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->dropColumn('patient_type');
        });
    }
};
