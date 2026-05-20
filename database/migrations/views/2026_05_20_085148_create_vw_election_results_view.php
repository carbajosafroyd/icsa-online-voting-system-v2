<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement($this->dropViewIfExists());
        DB::statement($this->createView());
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement($this->dropViewIfExists());
    }

    private function createView(): string
    {
        return "
            CREATE VIEW vw_election_results AS
            SELECT 
                e.id AS election_id,
                e.title AS election_title,
                e.is_active AS election_is_active,
                e.end_datetime AS election_end_date,
                p.id AS position_id,
                p.name AS position_name,
                c.id AS candidate_id,
                u.name AS candidate_name,
                u.photo AS candidate_photo,
                c.partylist,
                c.course,
                c.year_level,
                c.votes_count AS total_votes,
                RANK() OVER (
                    PARTITION BY p.id 
                    ORDER BY c.votes_count DESC, u.name ASC
                ) AS current_rank
            FROM candidates c
            JOIN users u ON c.user_id = u.id
            JOIN positions p ON c.position_id = p.id
            JOIN elections e ON c.election_id = e.id
        ";
    }

    private function dropViewIfExists(): string
    {
        return "DROP VIEW IF EXISTS vw_election_results";
    }
};
