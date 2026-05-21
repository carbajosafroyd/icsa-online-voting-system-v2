<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Installs the sp_archive_election stored procedure.
     * 
     * Technical Rationale:
     * This procedure implements Data Warehousing logic at the database level.
     * It ensures atomicity: either all votes are moved to history and cleared 
     * from the active table, or nothing happens.
     */
    public function up(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_archive_election');

        DB::unprepared("
            CREATE PROCEDURE sp_archive_election(
                IN p_election_id INT
            )
            BEGIN
                DECLARE v_is_active TINYINT;
                DECLARE v_is_archived TINYINT;

                -- Error Handler: Rollback on any failure
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    RESIGNAL;
                END;

                START TRANSACTION;

                -- 1. Check if election exists and its status
                SELECT is_active, is_archived INTO v_is_active, v_is_archived
                FROM elections
                WHERE id = p_election_id;

                IF v_is_active = 1 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot archive an active election.';
                ELSEIF v_is_archived = 1 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Election is already archived.';
                ELSE
                    -- 2. Move data to history table
                    INSERT INTO votes_history (vote_id, user_id, election_id, candidate_id, position_id, voted_at)
                    SELECT id, user_id, election_id, candidate_id, position_id, created_at
                    FROM votes
                    WHERE election_id = p_election_id;

                    -- 3. Delete from active votes table
                    DELETE FROM votes WHERE election_id = p_election_id;

                    -- 4. Mark election as archived
                    UPDATE elections SET is_archived = 1, is_active = 0 WHERE id = p_election_id;
                END IF;

                COMMIT;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_archive_election');
    }
};
