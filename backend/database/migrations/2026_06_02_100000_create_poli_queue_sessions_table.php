<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poli_queue_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poli_id')->constrained('polis')->cascadeOnDelete();
            $table->date('queue_date');
            $table->boolean('is_open')->default(true);
            $table->unsignedSmallInteger('quota_override')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->unique(['poli_id', 'queue_date'], 'uq_poli_queue_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poli_queue_sessions');
    }
};
