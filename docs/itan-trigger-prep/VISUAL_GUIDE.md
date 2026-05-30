# 🕵️ Security Visuals Guide (Itan's A+ Visual Evidence)

To get the highest marks, you must show the evaluators what's happening *under the hood*. Prepare these three visuals for your demonstration.

---

## 🖼️ Visual 1: The "Middleware Bridge" Proof
**Goal:** Show how Laravel and MySQL talk to each other.

1.  **Open the file:** `app/Http/Middleware/SetDatabaseSessionVariables.php`.
2.  **Highlight this specific line:**
    ```php
    DB::statement("SET @auth_user_id = ?", [$user->id]);
    ```
3.  **The Talking Point:** 
    *"This is the bridge. Every time a page loads, Laravel injects the user's ID directly into the MySQL session. This turns a 'dumb' database into a 'Context-Aware' security system."*

---

## 🖼️ Visual 2: The "Intelligent Search" Proof
**Goal:** Show your forensic logic for candidates.

1.  **Open the Trigger code** for `trg_before_user_delete` in your SQL editor.
2.  **Highlight this specific block:**
    ```sql
    IF (v_student_id IS NULL) THEN
        SELECT student_id, course, year_level, section 
        FROM candidates WHERE user_id = OLD.id;
    END IF;
    ```
3.  **The Talking Point:** 
    *"I want to highlight our **Fallback Logic**. If a user isn't in the voter table, the trigger intelligently pivots to the candidate table. This ensures no demographic data escapes the forensic snapshot, regardless of the user's role."*

---

## 🖼️ Visual 3: The "Log Cleanliness" Proof
**Goal:** Show how you avoid duplicate entries.

1.  **Open the User Insert Trigger.**
2.  **Highlight this line:**
    ```sql
    IF (NEW.role = "admin") THEN ...
    ```
3.  **The Talking Point:** 
    *"We implemented **Consolidated Logging**. The system is smart enough to know that Voters and Candidates have their own dedicated triggers. By making the User trigger ignore them, we ensure every activity creates **exactly one** clean entry, preventing log bloat while maintaining 100% accuracy."*

---

## 🖼️ Visual 4: The "Digit-Standard" Formatting
**Goal:** Show consistent UI display logic.

1.  **Open any log table** in the browser.
2.  **Point to a Course/Year** like "BSIT 2C".
3.  **The Talking Point:** 
    *"We standardized our demographic storage to use **integer-based year levels**. This allowed us to implement a regex-based display logic in Vue.js that guarantees a consistent 'BSIT 2C' format across all Audit and Activity logs."*
