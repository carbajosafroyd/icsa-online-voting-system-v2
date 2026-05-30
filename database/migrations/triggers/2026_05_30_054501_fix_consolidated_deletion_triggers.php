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
        // 1. Drop the problematic triggers
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_voter_profile_delete');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_candidate_delete');

        // 2. Create the MASTER Deletion Trigger (Lives on Users table)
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
    }
};
