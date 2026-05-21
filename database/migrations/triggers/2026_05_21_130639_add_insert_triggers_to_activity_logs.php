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
        // 1. Trigger for User Creation (Registration/Admin adding user)
        DB::unprepared('
            CREATE TRIGGER trg_after_user_insert 
            AFTER INSERT ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                -- Check if an admin performed the action
                IF (@auth_user_id IS NOT NULL AND @auth_user_role = "admin") THEN
                    SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " created ");
                ELSE
                    SET v_performer_prefix = "New account created: ";
                END IF;

                SET v_desc = CONCAT(v_performer_prefix, NEW.name, " (", NEW.email, ") with role ", NEW.role);

                INSERT INTO activity_logs (
                    user_id, performer_id, performer_name, user_name, user_email, 
                    action, description, created_at
                )
                VALUES (
                    NEW.id, @auth_user_id, @auth_user_name, NEW.name, NEW.email, 
                    "CREATED", v_desc, NOW()
                );
            END
        ');

        // 2. Trigger for Candidate Profile Creation (When a user is made a candidate)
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

                SET v_desc = CONCAT(v_performer_prefix, v_user_name, " as a candidate for ", v_position_name, " in ", v_election_title);

                INSERT INTO activity_logs (
                    user_id, performer_id, performer_name, user_name, user_email, student_id,
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    NEW.user_id, @auth_user_id, @auth_user_name, v_user_name, v_user_email, NULL,
                    NEW.course, NEW.year_level, NEW.section, "CREATED", v_desc, NOW()
                );
            END
        ');

        // 3. Trigger for Voter Profile Creation (When a voter registers/is added)
        DB::unprepared('
            CREATE TRIGGER trg_after_voter_profile_insert 
            AFTER INSERT ON voter_profiles 
            FOR EACH ROW
            BEGIN
                DECLARE v_user_name VARCHAR(255);
                DECLARE v_user_email VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                -- Fetch user info
                SELECT name, email INTO v_user_name, v_user_email FROM users WHERE id = NEW.user_id;

                -- Check if an admin performed the action
                IF (@auth_user_id IS NOT NULL AND @auth_user_role = "admin") THEN
                    SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " completed voter profile for ");
                ELSE
                    SET v_performer_prefix = "Voter profile completed for ";
                END IF;

                SET v_desc = CONCAT(v_performer_prefix, v_user_name, " (Student ID: ", NEW.student_id, ")");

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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_insert');
    }
};
