# ⚙️ The "Core Engine" Implementation Plan

This document details the exact execution strategy for the **"Big Three"** priorities. As the Technical Lead, completing these three objectives will secure the foundation of the project, fulfill the "Advanced Database System" academic requirements, and safely onboard your 4 team members.

---

## 🚀 Priority 1: The "Voting Engine" (Stored Procedure)

To move away from basic CRUD and demonstrate advanced database engineering, we will transfer the complex logic of casting a ballot directly into the MySQL engine.

### **The Objective**
Create a Stored Procedure named `sp_cast_ballot` that handles validation, insertion, and concurrency control.

### **Academic Value (What the instructor looks for):**
*   **Transaction Management (ACID):** Ensures that if a user votes for 5 positions, either all 5 save successfully, or none of them do. Prevents "partial ballots."
*   **Concurrency Control (Locking):** Uses `SELECT ... FOR UPDATE` to lock the voter's profile during execution, physically preventing the "Double Click" race condition.

### **Technical Implementation Strategy:**
1.  **Create Migration:** `php artisan make:migration create_sp_cast_ballot`
2.  **Draft SQL (Inside Migration's `up()` method using `DB::unprepared()`):**
    *   `START TRANSACTION;`
    *   Verify the election is currently `is_active = 1`.
    *   Verify the user hasn't voted yet (`SELECT has_voted FROM voter_profiles WHERE user_id = X FOR UPDATE;`).
    *   Insert the vote record(s) into the `votes` table.
    *   Update `voter_profiles.has_voted = 1`.
    *   Increment `candidates.votes_count = votes_count + 1`.
    *   `COMMIT;` (or `ROLLBACK;` if an error occurs).
3.  **Refactor Controller:** Update `VotingController@store` to simply execute `DB::statement('CALL sp_cast_ballot(?, ?, ?)', [$userId, $electionId, $candidateId])`.

---

## 🛡️ Priority 2: The "Security Guardian" (Database Triggers)

A professional voting system must have an immutable audit trail. We cannot trust the application layer alone to log events.

### **The Objective**
Create a highly secure, append-only `vote_audit_logs` table that automatically records data via MySQL Triggers.

### **Academic Value:**
*   **Event-Driven Logic:** Demonstrates how the database can react autonomously to data changes.
*   **Database Security:** Proves that even if the Laravel application code is compromised, the core database engine maintains a forensic history of all actions.

### **Technical Implementation Strategy:**
1.  **Create Audit Table:** `php artisan make:migration create_vote_audit_logs_table`
    *   Columns: `id`, `vote_id`, `user_id`, `action` (e.g., 'VOTE_CAST'), `db_user` (the MySQL user), `created_at`.
2.  **Create Trigger Migration:** `php artisan make:migration create_trg_audit_votes`
3.  **Draft SQL (Inside Migration using `DB::unprepared()`):**
    *   `CREATE TRIGGER trg_after_vote_insert AFTER INSERT ON votes FOR EACH ROW`
    *   `BEGIN`
    *   `INSERT INTO vote_audit_logs (vote_id, user_id, action, db_user, created_at) VALUES (NEW.id, NEW.user_id, 'VOTE_CAST', CURRENT_USER(), NOW());`
    *   `END`

---

## 🤝 Priority 3: The "Team Launch" (Orchestration)

With the database seeded correctly and the "Core Engine" planned out, it is time to bring your 4 teammates into the project without causing chaos.

### **The Objective**
Establish a safe, conflict-free collaboration environment using GitHub Desktop and provide clear, beginner-friendly tasks.

### **Actionable Steps for the Lead (You):**
1.  **Branch Protection:** 
    *   Go to GitHub.com -> Repository Settings -> Branches.
    *   Set `develop` as the default branch.
    *   Add a rule to `main`: "Require a pull request before merging" (This stops teammates from accidentally breaking the stable version).
2.  **The "Welcome to the Repo" README:**
    *   Update `README.md` with explicit, copy-paste instructions for the team:
        ```bash
        git clone <repo-url>
        composer install
        npm install
        cp .env.example .env
        php artisan key:generate
        php artisan migrate:fresh --seed
        npm run dev
        php artisan serve
        ```
3.  **The Kickoff Meeting (The Agenda):**
    *   **Minute 1-10:** Do a live demo of the working system (Login as Admin, show candidates, vote as a Voter).
    *   **Minute 11-20:** Ensure everyone successfully runs `php artisan migrate:fresh --seed` on their own laptops using GitHub Desktop.
    *   **Minute 21-30:** Assign the Phase 1 tasks.

### **Phase 1 Task Delegation (For Teammates):**
*Do not assign them the Stored Procedures or Triggers yet. Give them safe, isolated UI components.*
*   **Member 1 (UI Focus):** Refine the "Dashboard" look and feel for Voters.
*   **Member 2 (CRUD Focus):** Build the Admin UI to manage "Announcements" (Create, Read, Update, Delete).
*   **Member 3 (CRUD Focus):** Build the Admin UI to manage "Positions" (Create, Read, Update, Delete).
*   **Member 4 (Testing/Data Focus):** Manually test the system, find bugs, and expand the `ElectionScenarioSeeder` to have more candidates.

---

### 📝 Next Action

The Lead Architect (You) should execute **Priority 1 (The Voting Engine Migration)** first. Once the SQL is drafted and tested locally, the database is fully hardened and ready for the team to interact with it.
