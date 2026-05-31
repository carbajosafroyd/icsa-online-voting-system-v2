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

        // 1. Drop all old activity log triggers to start fresh
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_voter_profile_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_candidate_delete');

        // --- USERS TABLE TRIGGERS ---

        // ONLY log if it's an Admin (Voters/Candidates are logged by their profile triggers)
        DB::unprepared('
            CREATE TRIGGER trg_after_user_insert 
            AFTER INSERT ON users 
            FOR EACH ROW
            BEGIN
                IF (NEW.role = "admin") THEN
                    INSERT INTO activity_logs (
                        user_id, performer_id, performer_name, user_name, user_email, 
                        action, description, created_at
                    )
                    VALUES (
                        NEW.id, @auth_user_id, @auth_user_name, NEW.name, NEW.email, 
                        "CREATED", CONCAT("Admin ", IFNULL(@auth_user_name, "System"), " created a new administrator account: ", NEW.name), NOW()
                    );
                END IF;
            END
        ');

        // Log Name/Email/Role changes for EVERYONE
        DB::unprepared('
            CREATE TRIGGER trg_after_user_update 
            AFTER UPDATE ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_student_id VARCHAR(255);
                DECLARE v_course VARCHAR(255);
                DECLARE v_year_level VARCHAR(255);
                DECLARE v_section VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                IF (OLD.name <> NEW.name OR OLD.email <> NEW.email OR OLD.role <> NEW.role OR OLD.password <> NEW.password) THEN
                    IF (@auth_user_id IS NOT NULL AND @auth_user_id <> NEW.id AND @auth_user_role = "admin") THEN
                        SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " changed ");
                    END IF;

                    -- Fetch demographics
                    SELECT student_id, course, year_level, section INTO v_student_id, v_course, v_year_level, v_section
                    FROM voter_profiles WHERE user_id = NEW.id LIMIT 1;
                    
                    IF (v_student_id IS NULL) THEN
                        SELECT student_id, course, year_level, section INTO v_student_id, v_course, v_year_level, v_section
                        FROM candidates WHERE user_id = NEW.id LIMIT 1;
                    END IF;

                    IF (OLD.name <> NEW.name) THEN SET v_desc = CONCAT(v_performer_prefix, OLD.name, "\'s name to ", NEW.name); END IF;
                    IF (OLD.email <> NEW.email) THEN 
                        IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                        SET v_desc = CONCAT(v_desc, v_performer_prefix, "Email from ", OLD.email, " to ", NEW.email); 
                    END IF;
                    IF (OLD.password <> NEW.password) THEN 
                        IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                        SET v_desc = CONCAT(v_desc, v_performer_prefix, "Account password updated"); 
                    END IF;

                    INSERT INTO activity_logs (
                        user_id, performer_id, performer_name, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (NEW.id, @auth_user_id, @auth_user_name, NEW.name, NEW.email, v_student_id, v_course, v_year_level, v_section, "UPDATED", v_desc, NOW());
                END IF;
            END
        ');

        // MASTER Deletion Trigger (Lives on Users table)
        // This ensures every single deletion is logged exactly ONCE.
        DB::unprepared('
            CREATE TRIGGER trg_before_user_delete 
            BEFORE DELETE ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_student_id VARCHAR(255) DEFAULT NULL;
                DECLARE v_course VARCHAR(255) DEFAULT NULL;
                DECLARE v_year_level VARCHAR(255) DEFAULT NULL;
                DECLARE v_section VARCHAR(255) DEFAULT NULL;
                DECLARE v_desc TEXT;

                -- 🔍 INTELLIGENT SEARCH: Capture demographics before they are purged by cascade
                -- Check voter_profiles first
                SELECT student_id, course, year_level, section INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = OLD.id LIMIT 1;
                
                -- If not found, check candidates table
                IF (v_student_id IS NULL) THEN
                    SELECT student_id, course, year_level, section INTO v_student_id, v_course, v_year_level, v_section
                    FROM candidates WHERE user_id = OLD.id LIMIT 1;
                END IF;

                -- Construct the description based on role and performer
                IF (OLD.role = "admin") THEN
                    SET v_desc = CONCAT("Administrator account for ", OLD.name, " was deleted.");
                ELSE
                    IF (@auth_user_id IS NOT NULL AND @auth_user_id <> OLD.id AND @auth_user_role = "admin") THEN
                        SET v_desc = CONCAT("Admin ", @auth_user_name, " permanently deleted the account for ", OLD.name, " (", OLD.email, ").");
                    ELSE
                        SET v_desc = CONCAT("User account for ", OLD.name, " (", OLD.email, ") was permanently deleted.");
                    END IF;
                END IF;

                -- Insert into activity logs
                INSERT INTO activity_logs (
                    user_id, performer_id, performer_name, user_name, user_email, student_id, 
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    OLD.id, @auth_user_id, @auth_user_name, OLD.name, OLD.email, v_student_id, 
                    v_course, v_year_level, v_section, "DELETED", v_desc, NOW()
                );
            END
        ');

        // --- VOTER PROFILES TABLE TRIGGERS ---

        DB::unprepared('
            CREATE TRIGGER trg_after_voter_profile_insert 
            AFTER INSERT ON voter_profiles 
            FOR EACH ROW
            BEGIN
                DECLARE v_name VARCHAR(255);
                DECLARE v_email VARCHAR(255);
                SELECT name, email INTO v_name, v_email FROM users WHERE id = NEW.user_id;

                INSERT INTO activity_logs (
                    user_id, performer_id, performer_name, user_name, user_email, student_id, 
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    NEW.user_id, @auth_user_id, @auth_user_name, v_name, v_email, NEW.student_id, 
                    NEW.course, NEW.year_level, NEW.section, "CREATED", CONCAT("New voter account created for ", v_name, " (Student ID: ", NEW.student_id, ")"), NOW()
                );
            END
        ');

        DB::unprepared('
            CREATE TRIGGER trg_after_voter_profile_update 
            AFTER UPDATE ON voter_profiles 
            FOR EACH ROW
            BEGIN
                DECLARE v_name VARCHAR(255);
                DECLARE v_email VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                IF (OLD.course <> NEW.course OR OLD.year_level <> NEW.year_level OR OLD.section <> NEW.section OR OLD.student_id <> NEW.student_id) THEN
                    SELECT name, email INTO v_name, v_email FROM users WHERE id = NEW.user_id;
                    
                    IF (@auth_user_id IS NOT NULL AND @auth_user_id <> NEW.user_id AND @auth_user_role = "admin") THEN
                        SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " updated ");
                    END IF;

                    IF (OLD.course <> NEW.course) THEN SET v_desc = CONCAT(v_performer_prefix, "Course from ", OLD.course, " to ", NEW.course); END IF;
                    IF (OLD.year_level <> NEW.year_level) THEN 
                        IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                        SET v_desc = CONCAT(v_desc, v_performer_prefix, "Year level from ", OLD.year_level, " to ", NEW.year_level); 
                    END IF;

                    INSERT INTO activity_logs (
                        user_id, performer_id, performer_name, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (NEW.user_id, @auth_user_id, @auth_user_name, v_name, v_email, NEW.student_id, NEW.course, NEW.year_level, NEW.section, "UPDATED", v_desc, NOW());
                END IF;
            END
        ');

        // --- CANDIDATES TABLE TRIGGERS ---

        DB::unprepared('
            CREATE TRIGGER trg_after_candidate_insert 
            AFTER INSERT ON candidates 
            FOR EACH ROW
            BEGIN
                DECLARE v_name VARCHAR(255);
                DECLARE v_email VARCHAR(255);
                DECLARE v_pos VARCHAR(255);
                DECLARE v_elec VARCHAR(255);

                SELECT name, email INTO v_name, v_email FROM users WHERE id = NEW.user_id;
                SELECT name INTO v_pos FROM positions WHERE id = NEW.position_id;
                SELECT title INTO v_elec FROM elections WHERE id = NEW.election_id;

                INSERT INTO activity_logs (
                    user_id, performer_id, performer_name, user_name, user_email, student_id, 
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    NEW.user_id, @auth_user_id, @auth_user_name, v_name, v_email, NEW.student_id, 
                    NEW.course, NEW.year_level, NEW.section, "CREATED", CONCAT("Admin ", IFNULL(@auth_user_name, "System"), " assigned ", v_name, " as candidate for ", v_pos, " in ", v_elec), NOW()
                );
            END
        ');

        DB::unprepared('
            CREATE TRIGGER trg_after_candidate_update 
            AFTER UPDATE ON candidates 
            FOR EACH ROW
            BEGIN
                DECLARE v_name VARCHAR(255);
                DECLARE v_email VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                IF (OLD.course <> NEW.course OR OLD.year_level <> NEW.year_level OR OLD.section <> NEW.section OR OLD.student_id <> NEW.student_id) THEN
                    SELECT name, email INTO v_name, v_email FROM users WHERE id = NEW.user_id;
                    
                    IF (@auth_user_id IS NOT NULL AND @auth_user_id <> NEW.user_id AND @auth_user_role = "admin") THEN
                        SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " updated ");
                    END IF;

                    IF (OLD.course <> NEW.course) THEN SET v_desc = CONCAT(v_performer_prefix, "Course from ", OLD.course, " to ", NEW.course); END IF;
                    IF (OLD.year_level <> NEW.year_level) THEN 
                        IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                        SET v_desc = CONCAT(v_desc, v_performer_prefix, "Year level from ", OLD.year_level, " to ", NEW.year_level); 
                    END IF;

                    INSERT INTO activity_logs (
                        user_id, performer_id, performer_name, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (NEW.user_id, @auth_user_id, @auth_user_name, v_name, v_email, NEW.student_id, NEW.course, NEW.year_level, NEW.section, "UPDATED", v_desc, NOW());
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

        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_candidate_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
    }
};
