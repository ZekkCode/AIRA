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
            $table->boolean('is_priority')->default(false)->after('queue_estimate');
            $table->string('priority_note', 255)->nullable()->after('is_priority');
            $table->string('registration_channel', 20)->default('online')->after('priority_note');
            $table->string('qr_token', 80)->nullable()->unique()->after('registration_channel');
            $table->timestamp('qr_issued_at')->nullable()->after('qr_token');
            $table->timestamp('qr_verified_at')->nullable()->after('qr_issued_at');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("
                ALTER TABLE patient_schedule_selections
                MODIFY COLUMN registration_channel ENUM('online','walkin')
                NOT NULL DEFAULT 'online'
            ");
        }
    }

    public function down(): void
    {
        Schema::table('patient_schedule_selections', function (Blueprint $table) {
            $table->dropUnique(['qr_token']);
            $table->dropColumn([
                'is_priority',
                'priority_note',
                'registration_channel',
                'qr_token',
                'qr_issued_at',
                'qr_verified_at',
            ]);
        });
    }
};
