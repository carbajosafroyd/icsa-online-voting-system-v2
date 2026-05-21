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
        // Drop old trigger
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_user_update');

        // Re-create with password tracking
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

                -- 1. Name Change
                IF (OLD.name <> NEW.name) THEN
                    SET v_desc = CONCAT(OLD.name, " changed their name to ", NEW.name);
                END IF;

                -- 2. Email Change
                IF (OLD.email <> NEW.email) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Email changed from ", OLD.email, " to ", NEW.email);
                END IF;

                -- 3. Role Change
                IF (OLD.role <> NEW.role) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Role changed from ", OLD.role, " to ", NEW.role);
                END IF;

                -- 4. Password Change (Capture the fact, not the value)
                IF (OLD.password <> NEW.password) THEN
                    IF (v_desc <> "") THEN SET v_desc = CONCAT(v_desc, " | "); END IF;
                    SET v_desc = CONCAT(v_desc, "Account password was updated");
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We could revert to the previous version here if needed.
    }
};
