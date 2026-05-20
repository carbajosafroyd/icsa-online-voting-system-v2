<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the vw_voter_turnout view.
     * This view calculates the voter participation rate per Course and Year Level
     * for each election. It provides real-time Business Intelligence (BI)
     * for administrators to monitor engagement across different student groups.
     * 
     * Technical Rationale:
     * - Uses CROSS JOIN to ensure all course/year groups are represented even with 0 votes.
     * - Uses COUNT(DISTINCT) to ensure each voter is counted only once per election.
     * - Handles division-by-zero using IF() for mathematical safety.
     */
    public function up(): void
    {
        DB::unprepared("DROP VIEW IF EXISTS vw_voter_turnout");

        DB::unprepared("
            CREATE VIEW vw_voter_turnout AS
            SELECT 
                e.id AS election_id,
                e.title AS election_title,
                vp_all.course,
                vp_all.year_level,
                COUNT(DISTINCT vp_all.user_id) AS total_eligible,
                COUNT(DISTINCT v.user_id) AS total_voted,
                ROUND(
                    IF(COUNT(DISTINCT vp_all.user_id) > 0, 
                       (COUNT(DISTINCT v.user_id) / COUNT(DISTINCT vp_all.user_id)) * 100, 
                       0), 
                    2
                ) AS turnout_percentage
            FROM 
                elections e
            CROSS JOIN 
                voter_profiles vp_all
            LEFT JOIN 
                votes v ON v.election_id = e.id AND v.user_id = vp_all.user_id
            GROUP BY 
                e.id, e.title, vp_all.course, vp_all.year_level
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP VIEW IF EXISTS vw_voter_turnout");
    }
};
