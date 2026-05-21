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
        // 1. Trigger for User Updates (Name, Email)
        DB::unprepared('
            CREATE TRIGGER trg_after_user_update 
            AFTER UPDATE ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_student_id VARCHAR(255);
                DECLARE v_course VARCHAR(255);
                DECLARE v_year_level VARCHAR(255);
                DECLARE v_section VARCHAR(255);

                -- Fetch profile info if it exists
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = NEW.id;

                IF (OLD.name <> NEW.name OR OLD.email <> NEW.email) THEN
                    INSERT INTO activity_logs (
                        user_id, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (
                        NEW.id, NEW.name, NEW.email, v_student_id, 
                        v_course, v_year_level, v_section, "UPDATED", "User basic information updated (Name/Email)", NOW()
                    );
                END IF;
            END
        ');

        // 2. Trigger for Voter Profile Updates (Course, Year, Section)
        DB::unprepared('
            CREATE TRIGGER trg_after_voter_profile_update 
            AFTER UPDATE ON voter_profiles 
            FOR EACH ROW
            BEGIN
                DECLARE v_user_name VARCHAR(255);
                DECLARE v_user_email VARCHAR(255);

                -- Fetch user info
                SELECT name, email INTO v_user_name, v_user_email 
                FROM users WHERE id = NEW.user_id;

                IF (OLD.course <> NEW.course OR OLD.year_level <> NEW.year_level OR OLD.section <> NEW.section OR OLD.student_id <> NEW.student_id) THEN
                    INSERT INTO activity_logs (
                        user_id, user_name, user_email, student_id, 
                        course, year_level, section, action, description, created_at
                    )
                    VALUES (
                        NEW.user_id, v_user_name, v_user_email, NEW.student_id, 
                        NEW.course, NEW.year_level, NEW.section, "UPDATED", "Voter profile demographics updated (Course/Year/Section)", NOW()
                    );
                END IF;
            END
        ');

        // 3. Trigger for User Deletion (Capture snapshot before it is gone)
        DB::unprepared('
            CREATE TRIGGER trg_before_user_delete 
            BEFORE DELETE ON users 
            FOR EACH ROW
            BEGIN
                DECLARE v_student_id VARCHAR(255);
                DECLARE v_course VARCHAR(255);
                DECLARE v_year_level VARCHAR(255);
                DECLARE v_section VARCHAR(255);

                -- Fetch profile info before deletion
                SELECT student_id, course, year_level, section 
                INTO v_student_id, v_course, v_year_level, v_section
                FROM voter_profiles WHERE user_id = OLD.id;

                INSERT INTO activity_logs (
                    user_id, user_name, user_email, student_id, 
                    course, year_level, section, action, description, created_at
                )
                VALUES (
                    OLD.id, OLD.name, OLD.email, v_student_id, 
                    v_course, v_year_level, v_section, "DELETED", "User account and associated profile deleted", NOW()
                );
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_voter_profile_update');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_before_user_delete');
    }
};
