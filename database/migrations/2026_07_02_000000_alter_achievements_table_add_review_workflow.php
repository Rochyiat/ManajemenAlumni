<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->text('review_notes')->nullable()->after('photo');
            $table->boolean('is_published')->default(false)->after('review_notes');
            $table->boolean('is_featured')->default(false)->after('is_published');
            $table->timestamp('reviewed_at')->nullable()->after('is_featured');
            $table->foreignId('reviewed_by')->nullable()->after('reviewed_at')->constrained('users')->nullOnDelete();
            $table->foreignId('published_by')->nullable()->after('reviewed_by')->constrained('users')->nullOnDelete();
            $table->string('evidence_file')->nullable()->after('published_by');
        });
    }

    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropForeign(['published_by']);
            $table->dropColumn([
                'review_notes',
                'is_published',
                'is_featured',
                'reviewed_at',
                'reviewed_by',
                'published_by',
                'evidence_file',
            ]);
        });
    }
};
