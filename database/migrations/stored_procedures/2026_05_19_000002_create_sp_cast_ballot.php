<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_cast_ballot');

        DB::unprepared("
            CREATE PROCEDURE sp_cast_ballot(
                IN p_user_id BIGINT,
                IN p_election_id BIGINT,
                IN p_ballot_string TEXT
            )
            BEGIN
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

                DECLARE EXIT HANDLER FOR SQLEXCEPTION
                BEGIN
                    ROLLBACK;
                    RESIGNAL;
                END;

                START TRANSACTION;

                SELECT has_voted INTO v_has_voted
                FROM voter_profiles
                WHERE user_id = p_user_id
                
                FOR UPDATE;

                IF v_has_voted IS NULL THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'Voter profile not found. Please contact the administrator.';
                END IF;

                IF v_has_voted = 1 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'You have already cast your ballot.';
                END IF;

                SELECT COUNT(*) INTO v_already_voted
                FROM votes
                WHERE user_id = p_user_id
                  AND election_id = p_election_id;

                IF v_already_voted > 0 THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'You have already voted in this election.';
                END IF;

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

                SET v_remaining = p_ballot_string;

                ballot_loop: WHILE LENGTH(v_remaining) > 0 DO

                    SET v_comma_pos = LOCATE(',', v_remaining);

                    IF v_comma_pos > 0 THEN
                        SET v_pair = SUBSTRING(v_remaining, 1, v_comma_pos - 1);
                        SET v_remaining = SUBSTRING(v_remaining, v_comma_pos + 1);
                    ELSE
                        SET v_pair = v_remaining;
                        SET v_remaining = '';
                    END IF;

                    SET v_position_id = CAST(SUBSTRING_INDEX(v_pair, ':', 1) AS UNSIGNED);
                    SET v_candidate_id = CAST(SUBSTRING_INDEX(v_pair, ':', -1) AS UNSIGNED);

                    SELECT election_id INTO v_position_election
                    FROM positions
                    WHERE id = v_position_id;

                    IF v_position_election IS NULL OR v_position_election != p_election_id THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'Invalid position for this election.';
                    END IF;

                    SELECT position_id INTO v_candidate_position
                    FROM candidates
                    WHERE id = v_candidate_id;

                    IF v_candidate_position IS NULL OR v_candidate_position != v_position_id THEN
                        SIGNAL SQLSTATE '45000'
                        SET MESSAGE_TEXT = 'Invalid candidate for this position.';
                    END IF;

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

                    INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
                    VALUES (p_user_id, p_election_id, v_position_id, v_candidate_id, NOW(), NOW());

                    UPDATE candidates
                    SET votes_count = votes_count + 1
                    WHERE id = v_candidate_id;

                END WHILE ballot_loop;

                UPDATE voter_profiles
                SET has_voted = 1
                WHERE user_id = p_user_id;

                COMMIT;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS sp_cast_ballot');
    }
};
