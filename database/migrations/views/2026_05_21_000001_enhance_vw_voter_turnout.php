<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Enhances the vw_voter_turnout view to include 'section'.
     * This allows for more granular filtering and analytics on the Admin Dashboard.
     */
    public function up(): void
    {
        DB::unprepared("DROP VIEW IF EXISTS vw_voter_turnout");

        DB::unprepared("
            CREATE VIEW vw_voter_turnout AS
            SELECT 
                e.id AS election_id,
                e.title AS election_title,
                vp_all.course AS program,
                vp_all.year_level,
                vp_all.section,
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
                e.id, e.title, vp_all.course, vp_all.year_level, vp_all.section
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original view without section if needed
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
};
