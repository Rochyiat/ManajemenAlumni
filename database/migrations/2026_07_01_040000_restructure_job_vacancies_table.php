<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('job_vacancies');

        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title');
            $table->string('company_name');
            $table->string('company_logo')->nullable();
            $table->string('industry')->nullable();

            $table->enum('employment_type', ['full_time', 'part_time', 'internship', 'contract', 'freelance'])->default('full_time');
            $table->enum('work_mode', ['on_site', 'hybrid', 'remote'])->default('on_site');

            $table->string('location')->nullable();
            $table->decimal('salary_min', 15, 2)->nullable();
            $table->decimal('salary_max', 15, 2)->nullable();

            $table->string('experience_level')->nullable();
            $table->string('education_requirement')->nullable();

            $table->text('description');
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();

            $table->string('application_url')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();

            $table->date('deadline')->nullable();

            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('employment_type');
            $table->index('work_mode');
            $table->index('deadline');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');

        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('company');
            $table->text('description');
            $table->string('location')->nullable();
            $table->string('salary_range')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
};
