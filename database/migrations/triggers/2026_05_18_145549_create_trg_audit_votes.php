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
        if (app()->runningUnitTests()) {
            return;
        }

        DB::unprepared('
            CREATE TRIGGER trg_after_vote_insert 
            AFTER INSERT ON votes 
            FOR EACH ROW
            BEGIN
                DECLARE v_user_name VARCHAR(255);
                DECLARE v_user_email VARCHAR(255);
                DECLARE v_student_id VARCHAR(255);
                DECLARE v_course VARCHAR(255);
                DECLARE v_year_level VARCHAR(255);
                DECLARE v_section VARCHAR(255);
                DECLARE v_election_title VARCHAR(255);
                DECLARE log_exists INT;

                -- Check if we already logged this user voting in this election
                SELECT COUNT(*) INTO log_exists 
                FROM vote_audit_logs 
                WHERE user_id = NEW.user_id 
                  AND election_id = NEW.election_id 
                  AND action = "VOTED";

                -- Only insert if no log exists for this ballot
                IF log_exists = 0 THEN
                    -- Fetch user details from users table
                    SELECT name, email INTO v_user_name, v_user_email 
                    FROM users 
                    WHERE id = NEW.user_id;

                    -- Fetch student profile details from voter_profiles
                    SELECT student_id, course, year_level, section 
                    INTO v_student_id, v_course, v_year_level, v_section
                    FROM voter_profiles
                    WHERE user_id = NEW.user_id;

                    -- Fetch election title
                    SELECT title INTO v_election_title
                    FROM elections
                    WHERE id = NEW.election_id;

                    -- Insert into audit log with full analytical data
                    INSERT INTO vote_audit_logs (
                        election_id, election_title, user_id, student_id, user_name, user_email, 
                        course, year_level, section, action, vote_id, created_at
                    )
                    VALUES (
                        NEW.election_id, v_election_title, NEW.user_id, v_student_id, v_user_name, v_user_email, 
                        v_course, v_year_level, v_section, "VOTED", NEW.id, NOW()
                    );
                END IF;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_vote_insert');
    }
};
