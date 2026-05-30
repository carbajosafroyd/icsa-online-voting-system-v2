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
        // Drop existing candidate triggers
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_update');

        // 1. Fixed Candidate INSERT Trigger (Capture Student ID)
        DB::unprepared('
            CREATE TRIGGER trg_after_candidate_insert 
            AFTER INSERT ON candidates 
            FOR EACH ROW
            BEGIN
                DECLARE v_user_name VARCHAR(255);
                DECLARE v_user_email VARCHAR(255);
                DECLARE v_election_title VARCHAR(255);
                DECLARE v_position_name VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                -- Fetch user info
                SELECT name, email INTO v_user_name, v_user_email FROM users WHERE id = NEW.user_id;
                
                -- Fetch election info
                SELECT title INTO v_election_title FROM elections WHERE id = NEW.election_id;
                
                -- Fetch position info
                SELECT name INTO v_position_name FROM positions WHERE id = NEW.position_id;

                -- Check if an admin performed the action
                IF (@auth_user_id IS NOT NULL AND @auth_user_role = "admin") THEN
                    SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " assigned ");
                ELSE
                    SET v_performer_prefix = "Profile created: ";
                END IF;

                SET v_desc = CONCAT(v_performer_prefix, v_user_name, " (Student ID: ", NEW.student_id, ") as a candidate for ", v_position_name, " in ", v_election_title);

                INSERT INTO activity_logs (
                    user_id, performer_id, performer_name, user_name, user_email, student_id,
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    NEW.user_id, @auth_user_id, @auth_user_name, v_user_name, v_user_email, NEW.student_id,
                    NEW.course, NEW.year_level, NEW.section, "CREATED", v_desc, NOW()
                );
            END
        ');

        // 2. New Candidate UPDATE Trigger (Capture Demographic changes for candidates)
        DB::unprepared('
            CREATE TRIGGER trg_after_candidate_update 
            AFTER UPDATE ON candidates 
            FOR EACH ROW
            BEGIN
                DECLARE v_user_name VARCHAR(255);
                DECLARE v_user_email VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                -- Check if an admin performed the action
                IF (@auth_user_id IS NOT NULL AND @auth_user_id <> NEW.user_id AND @auth_user_role = "admin") THEN
                    SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " updated ");
                END IF;

                -- Fetch user info
                SELECT name, email INTO v_user_name, v_user_email FROM users WHERE id = NEW.user_id;

                -- Construct detailed description
                IF (OLD.student_id <> NEW.student_id) THEN
                    SET v_desc = CONCAT(v_performer_prefix, "Student ID from ", OLD.student_id, " to ", NEW.student_id);
                END IF;

                IF (OLD.course <> NEW.course) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, v_performer_prefix, "Course from ", OLD.course, " to ", NEW.course);
                END IF;

                IF (OLD.year_level <> NEW.year_level) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, v_performer_prefix, "Year level from ", OLD.year_level, " to ", NEW.year_level);
                END IF;

                IF (OLD.section <> NEW.section) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, v_performer_prefix, "Section from ", OLD.section, " to ", NEW.section);
                END IF;

                IF (v_desc <> "") THEN
                    INSERT INTO activity_logs (
                        user_id, performer_id, performer_name, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (
                        NEW.user_id, @auth_user_id, @auth_user_name, v_user_name, v_user_email, NEW.student_id, 
                        NEW.course, NEW.year_level, NEW.section, "UPDATED", v_desc, NOW()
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
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_update');
    }
};
