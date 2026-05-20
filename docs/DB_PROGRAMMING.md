# 💻 Advanced Database Programming

This system moves critical business logic into the database using **Programmable Objects**. This ensures that data integrity is maintained regardless of which application (Web, Mobile, or CLI) connects to the database.

---

## 1. Stored Procedures: `sp_cast_ballot`

The most critical operation in the system is casting a vote. Using a Stored Procedure provides:
1.  **Atomicity:** The entire voting process (validation + insertion) happens as one unit.
2.  **Performance:** Reduced network latency between the app server and DB server.
3.  **Security:** SQL Injection is mitigated by using parameterized procedures.

### **Logic Flow:**
```sql
CREATE PROCEDURE sp_cast_ballot(
    IN p_voter_id INT, 
    IN p_election_id INT, 
    IN p_candidate_id INT, 
    IN p_position_id INT
)
BEGIN
    -- 1. START TRANSACTION
    -- 2. Check if Election is Active
    -- 3. PESSIMISTIC LOCK: Check if user already voted for this position
    -- 4. INSERT INTO votes
    -- 5. COMMIT (or ROLLBACK on error)
END
```

---

## 2. Database Triggers: Audit & Aggregation

### **A. `trg_audit_votes` (Security)**
*   **Type:** `AFTER INSERT` on `votes`.
*   **Action:** Inserts a record into `vote_audit_logs` containing the `user_id`, `timestamp`, and `client_ip`.
*   **Why:** Provides an immutable record of voting activity for forensic analysis.

### **B. `trg_update_tally` (Performance)**
*   **Type:** `AFTER INSERT` on `votes`.
*   **Action:** Increments a `vote_count` column in a `candidates_stats` table.
*   **Why:** Prevents the need to run `COUNT(*)` on millions of rows every time a user views results.

---

## 3. Database Views: Clean Abstraction

We use **Views** to simplify complex reporting queries. This allows the Laravel developer to simply query `SELECT * FROM vw_live_results` instead of writing 10-line JOIN statements.

*   **`vw_election_results`**: Joins Candidates, Users, and Positions to show real-time standings.
*   **[`vw_voter_turnout`](./views/vw_voter_turnout.md)**: Calculates percentages of votes cast per Year Level and Course. [**(Testing Guide)**](./views/TESTING_TURNOUT_GUIDE.md)

---

## 4. Transaction Management & Concurrency Control

### **ACID Compliance**
*   **Atomicity:** All votes in a ballot are saved, or none are.
*   **Consistency:** The unique index ensures no double-voting is possible.
*   **Isolation:** We use **Pessimistic Locking** (`SELECT ... FOR UPDATE`) during the check phase to prevent race conditions where two simultaneous requests might both think the user hasn't voted yet.
*   **Durability:** InnoDB ensures that once a vote is committed, it survives a system crash.
