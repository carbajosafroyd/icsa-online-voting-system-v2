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
        // Drop old triggers first
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');

        // 1. Trigger for User Updates (Name, Email) with detailed descriptions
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

                -- Fetch profile info if it exists
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = NEW.id;

                -- Construct detailed description
                IF (OLD.name <> NEW.name) THEN
                    SET v_desc = CONCAT(OLD.name, " changed their name to ", NEW.name);
                END IF;

                IF (OLD.email <> NEW.email) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Email changed from ", OLD.email, " to ", NEW.email);
                END IF;

                IF (OLD.role <> NEW.role) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Role changed from ", OLD.role, " to ", NEW.role);
                END IF;

                IF (v_desc <> "") THEN
                    INSERT INTO activity_logs (
                        user_id, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (
                        NEW.id, NEW.name, NEW.email, v_student_id, 
                        v_course, v_year_level, v_section, "UPDATED", v_desc, NOW()
                    );
                END IF;
            END
        ');

        // 2. Trigger for Voter Profile Updates (Demographics) with detailed descriptions
        DB::unprepared('
            CREATE TRIGGER trg_after_voter_profile_update 
            AFTER UPDATE ON voter_profiles 
            FOR EACH ROW
            BEGIN
                DECLARE v_user_name VARCHAR(255);
                DECLARE v_user_email VARCHAR(255);
                DECLARE v_desc TEXT DEFAULT "";

                -- Fetch user info
                SELECT name, email INTO v_user_name, v_user_email 
                FROM users WHERE id = NEW.user_id;

                -- Construct detailed description
                IF (OLD.student_id <> NEW.student_id) THEN
                    SET v_desc = CONCAT("Student ID changed from ", OLD.student_id, " to ", NEW.student_id);
                END IF;

                IF (OLD.course <> NEW.course) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Course changed from ", OLD.course, " to ", NEW.course);
                END IF;

                IF (OLD.year_level <> NEW.year_level) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Year level changed from ", OLD.year_level, " to ", NEW.year_level);
                END IF;

                IF (OLD.section <> NEW.section) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Section changed from ", OLD.section, " to ", NEW.section);
                END IF;

                IF (v_desc <> "") THEN
                    INSERT INTO activity_logs (
                        user_id, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (
                        NEW.user_id, v_user_name, v_user_email, NEW.student_id, 
                        NEW.course, NEW.year_level, NEW.section, "UPDATED", v_desc, NOW()
                    );
                END IF;
            END
        ');

        // 3. Trigger for User Deletion with clearer summary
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

                -- Fetch profile info before deletion
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = OLD.id;

                SET v_desc = CONCAT("User account for ", OLD.name, " (", OLD.email, ") was permanently deleted.");

                INSERT INTO activity_logs (
                    user_id, user_name, user_email, student_id, 
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    OLD.id, OLD.name, OLD.email, v_student_id, 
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
        // Revert to basic triggers if necessary (omitted for brevity in this dev step)
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
    }
};
