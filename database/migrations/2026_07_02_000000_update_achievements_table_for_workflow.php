<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('achievements', 'featured')) {
            DB::statement("UPDATE achievements SET is_published = 1, is_featured = featured WHERE status IN ('published', 'approved')");

            DB::statement("UPDATE achievements SET status = 'approved' WHERE status = 'published'");

            DB::statement("UPDATE achievements SET is_published = 1 WHERE status = 'approved' AND is_published = 0");

            Schema::table('achievements', function (Blueprint $table) {
                if (Schema::hasIndex('achievements', ['featured'])) {
                    $table->dropIndex(['featured']);
                }
                $table->dropColumn('featured');
            });
        }

        $currentStatus = DB::select("SHOW COLUMNS FROM achievements WHERE Field = 'status'");
        if (! empty($currentStatus) && str_contains($currentStatus[0]->Type, 'enum')) {
            DB::statement("ALTER TABLE achievements MODIFY COLUMN status ENUM('draft','submitted','under_review','needs_revision','approved','rejected','archived') DEFAULT 'draft'");
        }
    }

    public function down(): void
    {
        DB::statement("UPDATE achievements SET status = 'published' WHERE status = 'approved' AND is_published = 1");

        Schema::table('achievements', function (Blueprint $table) {
            $table->boolean('featured')->default(false)->after('status');
        });

        DB::statement("UPDATE achievements SET featured = 1 WHERE is_featured = 1");

        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn(['review_notes', 'reviewed_by', 'reviewed_at', 'published_by', 'is_published', 'is_featured', 'evidence_file']);
        });

        DB::statement("ALTER TABLE achievements MODIFY COLUMN status ENUM('draft','published','archived') DEFAULT 'draft'");
    }
};
