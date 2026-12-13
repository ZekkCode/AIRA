<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nurse_staffs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->unique()->cascadeOnDelete();
            $table->string('nip', 50)->nullable()->unique();
            $table->string('jabatan', 100)->nullable();
            $table->string('unit', 100)->nullable();
            $table->string('shift', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nurse_staffs');
    }
};
