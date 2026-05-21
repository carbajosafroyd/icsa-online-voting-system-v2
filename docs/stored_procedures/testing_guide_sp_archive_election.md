# 🧪 Testing Guide: `sp_archive_election`

> **A comprehensive guide to verifying the Election Archiving Stored Procedure, ensuring Atomic Data Lifecycle Management.**

---

## 🏗️ Level 1: Database Engine Test (The "Source of Truth")

These tests ensure the MySQL engine handles the data migration and integrity constraints correctly.

### **Test 1.1: Verify Procedure Existence**
Run this in **phpMyAdmin** or your SQL tool:
```sql
SHOW PROCEDURE STATUS WHERE Db = DATABASE() AND Name = 'sp_archive_election';
```
✅ **Expected:** The procedure appears in the list.

### **Test 1.2: Atomic Data Migration**
Verify that votes are moved from `votes` to `votes_history` for a specific election.
1.  **Count current votes** for election ID `1`:
    ```sql
    SELECT COUNT(*) FROM votes WHERE election_id = 1; -- Note this: [A]
    SELECT COUNT(*) FROM votes_history WHERE election_id = 1; -- Should be 0
    ```
2.  **Execute the archive:**
    ```sql
    CALL sp_archive_election(1);
    ```
3.  **Verify the move:**
    ```sql
    SELECT COUNT(*) FROM votes WHERE election_id = 1; -- Should be 0
    SELECT COUNT(*) FROM votes_history WHERE election_id = 1; -- Should be [A]
    ```
✅ **Expected:** No records left in `votes`, all records exist in `votes_history`.

---

## 🛡️ Level 2: Business Logic & Boundary Test (Defensive Coding)

These tests prove that the procedure's logic protects the database from illegal actions.

### **Test 2.1: Prevent Archiving Active Elections**
1.  **Ensure election is active:**
    ```sql
    UPDATE elections SET is_active = 1 WHERE id = 1;
    ```
2.  **Try to archive:**
    ```sql
    CALL sp_archive_election(1);
    ```
✅ **Expected:** MySQL Error: `SQLSTATE [45000]: Cannot archive an active election.`

### **Test 2.2: Prevent Double Archiving**
1.  **Ensure election is ended and already archived:**
    ```sql
    UPDATE elections SET is_active = 0, is_archived = 1 WHERE id = 1;
    ```
2.  **Try to archive again:**
    ```sql
    CALL sp_archive_election(1);
    ```
✅ **Expected:** MySQL Error: `SQLSTATE [45000]: Election is already archived.`

---

## 🖥️ Level 3: User Interface Test (The "End-to-End" Flow)

Verify that the Laravel backend and Vue frontend interact correctly with the database logic.

### **Test 3.1: Admin "Archive" Button Visibility**
1.  Navigate to the **Admin > Elections** page.
2.  Find an **Active** election card.
✅ **Expected:** Only "End Election" button is visible.
3.  Click "End Election".
✅ **Expected:** The amber "Archive Election" button appears.

### **Test 3.2: Full Archival Workflow**
1.  Click **"Archive Election"** on an ended election.
2.  Confirm the modal: "This action cannot be undone."
✅ **Expected:** A success toast appears: *"Election data has been moved to history and archived successfully."*
✅ **Expected:** The election badge updates to **"Archived"**.
✅ **Expected:** The "Edit" and "Delete" buttons for that election are disabled or hidden.

---

## 📊 Level 4: Forensic Verification (The "A+" Move)

Check the **Audit Trail** and **Timestamp Integrity**.

1.  **Check `voted_at` persistence:**
    ```sql
    SELECT voted_at FROM votes_history LIMIT 1;
    ```
✅ **Expected:** The timestamp matches the original vote time, not the time of archiving.

2.  **Check `archived_at` precision:**
    ```sql
    SELECT archived_at FROM votes_history LIMIT 1;
    ```
✅ **Expected:** The timestamp reflects the exact moment the procedure was called.
