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
        // Drop old triggers
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');

        // 1. Enhanced User Update Trigger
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

                -- Check if an admin performed the action
                IF (@auth_user_id IS NOT NULL AND @auth_user_id <> NEW.id AND @auth_user_role = "admin") THEN
                    SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " changed ");
                END IF;

                -- Fetch profile info
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = NEW.id;

                -- Construct detailed description
                IF (OLD.name <> NEW.name) THEN
                    SET v_desc = CONCAT(v_performer_prefix, OLD.name, "\'s name to ", NEW.name);
                END IF;

                IF (OLD.email <> NEW.email) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, v_performer_prefix, "Email from ", OLD.email, " to ", NEW.email);
                END IF;

                IF (OLD.role <> NEW.role) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, v_performer_prefix, "Role from ", OLD.role, " to ", NEW.role);
                END IF;

                IF (OLD.password <> NEW.password) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, v_performer_prefix, "Account password");
                    IF (v_performer_prefix <> "") THEN SET v_desc = CONCAT(v_desc, " updated"); 
                    ELSE SET v_desc = CONCAT(v_desc, " was updated"); END IF;
                END IF;

                IF (v_desc <> "") THEN
                    INSERT INTO activity_logs (
                        user_id, performer_id, performer_name, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (
                        NEW.id, @auth_user_id, @auth_user_name, NEW.name, NEW.email, v_student_id, 
                        v_course, v_year_level, v_section, "UPDATED", v_desc, NOW()
                    );
                END IF;
            END
        ');

        // 2. Enhanced Voter Profile Update Trigger
        DB::unprepared('
            CREATE TRIGGER trg_after_voter_profile_update 
            AFTER UPDATE ON voter_profiles 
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
                SELECT name, email INTO v_user_name, v_user_email 
                FROM users WHERE id = NEW.user_id;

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

        // 3. Enhanced User Deletion Trigger
        DB::unprepared('
            CREATE TRIGGER trg_before_user_delete 
            BEFORE DELETE ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_student_id VARCHAR(255);
                DECLARE v_course VARCHAR(255);
                DECLARE v_year_level VARCHAR(255);
                DECLARE v_section VARCHAR(255);
                DECLARE v_desc TEXT;

                -- Fetch profile info
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = OLD.id;

                IF (@auth_user_id IS NOT NULL AND @auth_user_id <> OLD.id AND @auth_user_role = "admin") THEN
                    SET v_desc = CONCAT("Admin ", @auth_user_name, " permanently deleted the account for ", OLD.name, " (", OLD.email, ").");
                ELSE
                    SET v_desc = CONCAT("User account for ", OLD.name, " (", OLD.email, ") was permanently deleted.");
                END IF;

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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to non-performer triggers if necessary
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
    }
};
