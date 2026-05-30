<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * This migration implements professional Indexing Strategies to ensure 
     * the system remains high-performing under heavy load.
     */
    public function up(): void
    {
        // 1. COMPOSITE INDEX for Analytics (Turnout View)
        // Optimized for: GROUP BY course, year_level, section
        Schema::table('voter_profiles', function (Blueprint $table) {
            $table->index(['course', 'year_level', 'section'], 'idx_voter_demographics');
        });

        // 2. COVERING INDEX for Live Results
        // This allows MySQL to calculate standings WITHOUT reading the main table rows.
        Schema::table('votes', function (Blueprint $table) {
            $table->index(['election_id', 'candidate_id', 'position_id'], 'idx_election_tally');
        });

        // 3. FULL-TEXT INDEX for Platform Search
        // Allows high-speed keyword searching in candidate platforms.
        // Using raw SQL as Blueprint support for FullText is DB-driver specific.
        DB::statement('ALTER TABLE candidates ADD FULLTEXT idx_candidate_platform (platform)');

        // 4. FORENSIC INDEX for Activity Logs
        // Optimized for: Filtering by student ID/Action and sorting by time.
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index(['user_id', 'action', 'created_at'], 'idx_log_search');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::table('voter_profiles', function (Blueprint $table) {
            $table->dropIndex('idx_voter_demographics');
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->dropIndex('idx_election_tally');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropIndex('idx_candidate_platform');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_log_search');
        });

        Schema::enableForeignKeyConstraints();
    }
};
