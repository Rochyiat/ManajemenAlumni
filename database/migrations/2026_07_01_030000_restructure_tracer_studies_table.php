<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tracer_studies');

        Schema::create('tracer_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained()->cascadeOnDelete();

            $table->enum('status', ['bekerja', 'kuliah', 'wirausaha', 'belum_bekerja']);
            $table->boolean('is_locked')->default(false);
            $table->timestamp('submitted_at')->nullable();

            // College info (kuliah)
            $table->string('college_name')->nullable();
            $table->string('college_major')->nullable();
            $table->string('college_degree')->nullable();
            $table->text('college_address')->nullable();

            // Employment info (bekerja)
            $table->string('company_name')->nullable();
            $table->string('job_position')->nullable();
            $table->text('company_address')->nullable();
            $table->string('employment_sector')->nullable();
            $table->decimal('salary_range', 15, 2)->nullable();
            $table->string('employment_duration')->nullable();
            $table->boolean('is_job_related_to_major')->nullable();

            // Entrepreneurship info (wirausaha)
            $table->string('business_name')->nullable();
            $table->string('business_type')->nullable();
            $table->text('business_address')->nullable();
            $table->string('business_sector')->nullable();
            $table->decimal('business_revenue', 15, 2)->nullable();
            $table->integer('business_employees')->nullable();

            // Unemployed info (belum_bekerja)
            $table->string('unemployed_reason')->nullable();
            $table->text('unemployed_details')->nullable();
            $table->boolean('is_looking_for_work')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique('alumni_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracer_studies');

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
    }
};
