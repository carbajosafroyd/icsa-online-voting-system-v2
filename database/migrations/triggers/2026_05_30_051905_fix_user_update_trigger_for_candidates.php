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
        // 1. Drop the old trigger
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');

        // 2. Create the enhanced trigger with Intelligent Demographic Search
        DB::unprepared('
            CREATE TRIGGER trg_after_user_update 
            AFTER UPDATE ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_student_id VARCHAR(255) DEFAULT NULL;
                DECLARE v_course VARCHAR(255) DEFAULT NULL;
                DECLARE v_year_level VARCHAR(255) DEFAULT NULL;
                DECLARE v_section VARCHAR(255) DEFAULT NULL;
                DECLARE v_desc TEXT DEFAULT "";
                DECLARE v_performer_prefix VARCHAR(255) DEFAULT "";

                -- Check if an admin performed the action
                IF (@auth_user_id IS NOT NULL AND @auth_user_id <> NEW.id AND @auth_user_role = "admin") THEN
                    SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " changed ");
                END IF;

                -- 🔍 INTELLIGENT SEARCH: Try voter_profiles first
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = NEW.id
                LIMIT 1;

                -- 🔍 If not found, try candidates table
                IF (v_student_id IS NULL) THEN
                    SELECT student_id, course, year_level, section 
                    INTO v_student_id, v_course, v_year_level, v_section
                    FROM candidates WHERE user_id = NEW.id
                    LIMIT 1;
                END IF;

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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
    }
};
