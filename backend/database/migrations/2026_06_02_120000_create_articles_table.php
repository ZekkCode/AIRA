<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 255)->unique();
            $table->text('content')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('category', 100)->nullable();
            $table->string('image', 255)->nullable();
            $table->string('read_time', 20)->nullable();
            $table->foreignId('author_id')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'category'], 'idx_articles_listing');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
