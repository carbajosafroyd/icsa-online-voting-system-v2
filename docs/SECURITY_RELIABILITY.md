# 🛡️ Security & Reliability

Voting systems are high-stakes. A single lost vote or a double-vote can invalidate an entire election. We address this at the database level.

---

## 1. Mitigating Race Conditions

### **The Scenario:**
Two concurrent requests from the same user reach the server at the exact same millisecond. Both check `IF (voted == false)` and both receive `TRUE`. Both then insert a vote.

### **The Professional Solution:**
1.  **Unique Composite Index:** (Database Level). The second insert WILL fail at the engine level with a `Duplicate Entry` error.
2.  **Pessimistic Locking:** In our Stored Procedure, we use:
    ```sql
    SELECT id FROM votes WHERE user_id = X FOR UPDATE;
    ```
    This puts a "Write Lock" on the row. The second request must wait until the first request finishes its transaction.

---

## 2. SQL Injection Prevention

*   **Laravel Eloquent:** Uses PDO prepared statements by default.
*   **Stored Procedures:** All inputs are parameterized, meaning the SQL engine treats user input as *data*, never as *executable code*.

---

## 3. Advanced Audit Logging

Most systems log activity in a text file. We log it in a **Secured Audit Table**:

`vote_audit_logs`
*   **Trigger-based:** The application cannot "forget" to log an action. The database trigger handles it automatically upon every `INSERT` into the `votes` table.
*   **Data Captured:**
    *   `vote_id`
    *   `voter_id`
    *   `db_user` (Identifies if a change was made by the app or manually by a DBA in phpMyAdmin).
    *   `created_at`

---

## 4. Scalability & Bottleneck Management

*   **Problem:** High traffic during the final minutes of an election.
*   **Solution:** We use **Read-Write Splitting** concepts. All writes (voting) go to the transactional `votes` table. All reads (results) come from the pre-aggregated `vw_live_results` View or a specialized tally table. This prevents the dashboard from slowing down the voting booth.
