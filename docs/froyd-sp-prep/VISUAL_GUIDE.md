# 🕵️ Forensic Visuals Guide (The "A+" Visual Evidence)

To get the highest marks in **Complexity and Composition**, you must show the instructor what's happening *under the hood*. Prepare these two visuals for your demo.

---

## 🖼️ Visual 1: The "Double-Click Protection" Proof
**Goal:** Show that you understand Pessimistic Locking.

1.  **Open the Procedure code** in your SQL editor.
2.  **Highlight this specific block:**
    ```sql
    SELECT has_voted INTO v_has_voted
    FROM voter_profiles
    WHERE user_id = p_user_id
    FOR UPDATE; -- <--- HIGHLIGHT THIS
    ```
3.  **The Talking Point:** 
    *"I want to highlight the `FOR UPDATE` clause here. This isn't a normal SELECT. This puts an exclusive lock on the voter's row at the storage engine level. It forces concurrent requests to queue up, making our system physically immune to duplicate votes."*

---

## 🖼️ Visual 2: The "Atomic Cleanup" Proof
**Goal:** Show how `sp_archive_election` handles thousands of records safely.

1.  **Open the Archiving Procedure.**
2.  **Highlight this specific block:**
    ```sql
    INSERT INTO votes_history (...) SELECT ... FROM votes;
    DELETE FROM votes WHERE election_id = p_election_id;
    ```
3.  **The Talking Point:** 
    *"Our Archiving procedure uses a 'Bulk Move' pattern. Instead of row-by-row deletion which is slow, we use set-based logic. Most importantly, because it is wrapped in a `START TRANSACTION`, if the `DELETE` fails after the `INSERT`, the entire operation reverts. We never risk losing data or leaving the database in a partial state."*

---

## 📊 Visual 3: The "Sealed" State
**Goal:** Show how the database state controls the entire UI.

1.  **Open the `elections` table.**
2.  **Show the `is_archived` column** set to `1`.
3.  **The Talking Point:** 
    *"We implemented a 'Finite State Machine' in our database. The `is_archived` bit acts as a logical gateway. Once the database seals this record, our application-level logic automatically disables all editing features across the entire system. The Database is the 'Single Source of Truth' for the election's lifecycle."*
