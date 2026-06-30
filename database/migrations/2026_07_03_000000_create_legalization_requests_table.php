<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legalization_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->foreignId('alumni_id')->constrained('alumnis')->cascadeOnDelete();
            $table->enum('document_type', ['diploma', 'academic_transcript', 'certificate', 'other'])->default('diploma');
            $table->string('document_number')->nullable();
            $table->unsignedSmallInteger('copies')->default(1);
            $table->string('purpose')->nullable();
            $table->text('notes')->nullable();
            $table->string('uploaded_document')->nullable();
            $table->enum('status', [
                'draft', 'submitted', 'document_verification', 'verified', 'needs_revision',
                'rejected', 'processing', 'ready_for_pickup', 'completed', 'archived',
            ])->default('draft');
            $table->text('verification_notes')->nullable();
            $table->text('processing_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('document_type');
            $table->index('alumni_id');
            $table->index('request_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legalization_requests');
    }
};
