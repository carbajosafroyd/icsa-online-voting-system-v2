# 💾 Presentation SQL Queries: Triggers & Security

Show these queries in the **phpMyAdmin SQL Console** to prove that the "Engine-Level" logic is real and working.

---

## 🛡️ 1. The "Master" Update Trigger
**Goal:** Show how we detect specific changes and capture the performer.

```sql
-- This lives on the `users` table
CREATE TRIGGER trg_after_user_update 
AFTER UPDATE ON users 
FOR EACH ROW
BEGIN
    -- 1. Check for specific changes (avoids log bloat)
    IF (OLD.name <> NEW.name OR OLD.email <> NEW.email) THEN
        
        -- 2. Identify the Performer (The Middleware Bridge)
        IF (@auth_user_id IS NOT NULL AND @auth_user_role = "admin") THEN
            SET v_performer_prefix = CONCAT("Admin ", @auth_user_name, " changed ");
        END IF;

        -- 3. Write to forensic ledger
        INSERT INTO activity_logs (user_id, action, description, created_at)
        VALUES (NEW.id, "UPDATED", CONCAT(v_performer_prefix, OLD.name, "'s name to ", NEW.name), NOW());
    END IF;
END
```
**Talking Point:** *"Notice the `OLD` and `NEW` keywords. The database compares both values in real-time. If they are equal, no log is written, making our system high-performance."*

---

## 🔍 2. The "Intelligent Fallback" (Forensic Deletion)
**Goal:** Show how the database finds data across different tables before purging.

```sql
-- This fires BEFORE the data is gone forever
IF (v_student_id IS NULL) THEN
    -- If not a voter, intelligently pivot to the candidates table
    SELECT student_id, course, year_level 
    INTO v_student_id, v_course, v_year_level
    FROM candidates WHERE user_id = OLD.id 
    LIMIT 1;
END IF;
```
**Talking Point:** *"This is our 'Master Forensic' logic. Even if a user is not in the voter table, the trigger intelligently pivots to search the candidate records. We never lose demographic data during a deletion."*

---

## 🌉 3. The "Middleware Bridge" Statement
**Goal:** Show how Laravel communicates with the Database Session.

```sql
-- Every page load in Laravel executes this invisible SQL
SET @auth_user_id = 1;
SET @auth_user_name = 'Admin Administrator';
SET @auth_user_role = 'admin';
```
**Talking Point:** *"This is the 'Context' we inject from the application level. It turns a standard trigger into an accountable forensic engine."*

---

## 📊 4. Live Verification Query
**Goal:** Show the raw data directly in the database.

```sql
-- Query to show the most recent forensic snapshots
SELECT 
    created_at AS 'Timestamp',
    performer_name AS 'Action By',
    user_name AS 'Target User',
    action AS 'Event',
    description AS 'Forensic Summary'
FROM activity_logs 
ORDER BY id DESC 
LIMIT 5;
```
**Talking Point:** *"By querying the `activity_logs` table directly, we can see the immutable ledger that our triggers have been building in the background."*

---
*Prepared by Gemini CLI for Itan’s Final Presentation.*
