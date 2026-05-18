<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates the sp_cast_ballot stored procedure that handles the entire
     * vote submission process inside the MySQL engine. This moves critical
     * logic out of PHP and into the database for better security and
     * concurrency control.
     *
     * Key concepts used:
     *   - Transaction Management (ACID): all votes save or none do
     *   - Pessimistic Locking (SELECT ... FOR UPDATE): prevents double-click
     *   - Input validation: checks election status, candidate-position match
     *   - max_selection enforcement: database-level limit per position
     */
    public function up(): void
    {
        // Drop the procedure first in case it already exists (safe re-run)
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_cast_ballot');

        DB::unprepared("
            CREATE PROCEDURE sp_cast_ballot(
                IN p_user_id BIGINT,
                IN p_election_id BIGINT,
                IN p_ballot_string TEXT
            )
            BEGIN
                -- ===========================================
                -- Variable declarations
                -- ===========================================
                DECLARE v_has_voted TINYINT DEFAULT 0;
                DECLARE v_already_voted INT DEFAULT 0;
                DECLARE v_election_active TINYINT DEFAULT 0;
                DECLARE v_pair TEXT;
                DECLARE v_remaining TEXT;
                DECLARE v_comma_pos INT;
                DECLARE v_position_id BIGINT;
                DECLARE v_candidate_id BIGINT;
                DECLARE v_candidate_position BIGINT;
                DECLARE v_position_election BIGINT;
                DECLARE v_max_selection INT;
                DECLARE v_current_count INT;

                -- ===========================================
                -- Error handler: rollback if anything fails
                -- ===========================================
                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    RESIGNAL;
                END;

                -- ===========================================
                -- BEGIN TRANSACTION
                -- ===========================================
                START TRANSACTION;

                -- -----------------------------------------
                -- Step 1: Lock the voter's profile row
                -- This uses SELECT ... FOR UPDATE which is a
                -- pessimistic lock. If two requests come in
                -- at the same time, the second one WAITS here
                -- until the first one finishes (commits/rolls back).
                -- -----------------------------------------
                SELECT has_voted INTO v_has_voted
                FROM voter_profiles
                WHERE user_id = p_user_id
                FOR UPDATE;

                -- If no profile found, the voter doesn't exist
                IF v_has_voted IS NULL THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Voter profile not found. Please contact the administrator.';
                END IF;

                -- Quick check using the has_voted flag
                IF v_has_voted = 1 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'You have already cast your ballot.';
                END IF;

                -- -----------------------------------------
                -- Step 2: Double-check against the votes table
                -- This is the per-election source of truth.
                -- The has_voted flag above is a quick check,
                -- but this query is the accurate one.
                -- -----------------------------------------
                SELECT COUNT(*) INTO v_already_voted
                FROM votes
                WHERE user_id = p_user_id
                  AND election_id = p_election_id;

                IF v_already_voted > 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'You have already voted in this election.';
                END IF;

                -- -----------------------------------------
                -- Step 3: Verify the election is active
                -- -----------------------------------------
                SELECT is_active INTO v_election_active
                FROM elections
                WHERE id = p_election_id;

                IF v_election_active IS NULL THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Election not found.';
                END IF;

                IF v_election_active = 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'This election is not currently active.';
                END IF;

                -- -----------------------------------------
                -- Step 4: Parse the ballot string and process
                -- each vote. Format: \"posId:candId,posId:candId\"
                --
                -- We use SUBSTRING_INDEX to split the string,
                -- which is a standard MySQL string function.
                -- -----------------------------------------
                SET v_remaining = p_ballot_string;

                ballot_loop: WHILE LENGTH(v_remaining) > 0 DO

                    -- Extract the next pair from the comma-separated list
                    SET v_comma_pos = LOCATE(',', v_remaining);

                    IF v_comma_pos > 0 THEN
                        SET v_pair = SUBSTRING(v_remaining, 1, v_comma_pos - 1);
                        SET v_remaining = SUBSTRING(v_remaining, v_comma_pos + 1);
                    ELSE
                        SET v_pair = v_remaining;
                        SET v_remaining = '';
                    END IF;

                    -- Split \"positionId:candidateId\" into separate values
                    SET v_position_id = CAST(SUBSTRING_INDEX(v_pair, ':', 1) AS UNSIGNED);
                    SET v_candidate_id = CAST(SUBSTRING_INDEX(v_pair, ':', -1) AS UNSIGNED);

                    -- Validate: position must belong to this election
                    SELECT election_id INTO v_position_election
                    FROM positions
                    WHERE id = v_position_id;

                    IF v_position_election IS NULL OR v_position_election != p_election_id THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'Invalid position for this election.';
                    END IF;

                    -- Validate: candidate must belong to this position
                    SELECT position_id INTO v_candidate_position
                    FROM candidates
                    WHERE id = v_candidate_id;

                    IF v_candidate_position IS NULL OR v_candidate_position != v_position_id THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'Invalid candidate for this position.';
                    END IF;

                    -- Validate: max_selection limit not exceeded
                    -- (e.g., if position allows picking 3 senators max)
                    SELECT max_selection INTO v_max_selection
                    FROM positions
                    WHERE id = v_position_id;

                    SELECT COUNT(*) INTO v_current_count
                    FROM votes
                    WHERE user_id = p_user_id
                      AND election_id = p_election_id
                      AND position_id = v_position_id;

                    IF v_current_count >= v_max_selection THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'Maximum candidate selection exceeded for a position.';
                    END IF;

                    -- *** Insert the vote record ***
                    INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
                    VALUES (p_user_id, p_election_id, v_position_id, v_candidate_id, NOW(), NOW());

                    -- *** Update the candidate's vote tally ***
                    UPDATE candidates
                    SET votes_count = votes_count + 1
                    WHERE id = v_candidate_id;

                END WHILE ballot_loop;

                -- -----------------------------------------
                -- Step 5: Mark the voter as having voted
                -- This flag is used by the UI for quick display
                -- -----------------------------------------
                UPDATE voter_profiles
                SET has_voted = 1
                WHERE user_id = p_user_id;

                -- ===========================================
                -- COMMIT — all votes saved successfully
                -- ===========================================
                COMMIT;
            END
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_cast_ballot');
    }
};
