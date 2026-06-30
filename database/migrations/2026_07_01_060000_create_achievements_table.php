<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained('alumnis')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('achievement_type', [
                'academic', 'professional', 'competition', 'entrepreneurship',
                'research', 'innovation', 'community_service', 'sports', 'arts', 'other',
            ])->default('other');
            $table->enum('achievement_level', [
                'school', 'district', 'city', 'provincial', 'national', 'international',
            ])->default('school');
            $table->string('organization')->nullable();
            $table->date('achievement_date')->nullable();
            $table->year('year')->nullable();
            $table->string('photo')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('achievement_type');
            $table->index('achievement_level');
            $table->index('featured');
            $table->index('year');
            $table->index('alumni_id');
            $table->index('created_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
