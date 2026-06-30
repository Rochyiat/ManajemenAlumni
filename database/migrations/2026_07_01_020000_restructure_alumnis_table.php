<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop tables that reference alumnis first
        Schema::dropIfExists('legalization_requests');
        Schema::dropIfExists('tracer_studies');
        Schema::dropIfExists('alumnis');

        // Recreate alumnis with new schema
        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('graduation_year_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained()->nullOnDelete();

            $table->string('nis')->nullable()->unique();
            $table->string('nisn')->unique();

            $table->string('full_name');
            $table->enum('gender', ['male', 'female'])->nullable();

            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();

            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();

            $table->string('profile_photo')->nullable();

            $table->string('education_level')->nullable();
            $table->string('current_university')->nullable();
            $table->string('major')->nullable();

            $table->string('employment_status')->nullable();
            $table->string('company_name')->nullable();
            $table->string('job_position')->nullable();
            $table->decimal('salary', 15, 2)->nullable();

            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();

            $table->text('bio')->nullable();
            $table->integer('total_legalisir')->default(0);

            $table->timestamps();
        });

        // Recreate tracer_studies
        Schema::create('tracer_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->string('current_job')->nullable();
            $table->string('company')->nullable();
            $table->decimal('salary_range', 15, 2)->nullable();
            $table->string('status')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Recreate legalization_requests
        Schema::create('legalization_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->integer('quantity')->default(1);
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legalization_requests');
        Schema::dropIfExists('tracer_studies');
        Schema::dropIfExists('alumnis');

        Schema::create('alumnis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->string('jurusan')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('nisn')->unique();
            $table->year('tahun_lulus');
            $table->enum('status', ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja']);
            $table->integer('total_legalisir')->default(0);
            $table->timestamps();
        });

        Schema::create('tracer_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->string('current_job')->nullable();
            $table->string('company')->nullable();
            $table->decimal('salary_range', 15, 2)->nullable();
            $table->string('status')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('legalization_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->integer('quantity')->default(1);
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }
};
