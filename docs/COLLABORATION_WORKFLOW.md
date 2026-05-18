# 🤝 Collaboration & Workflow

To work effectively as a 5-member team without Docker, we follow a **Migration-First** philosophy.

---

## 1. Local Development Setup

1.  **Uniform Database Name:** Everyone must name their local database `icsa_voting_db`.
2.  **Environment Sync:** Use `.env.example` as a template. Do **NOT** commit your personal `.env` file.
3.  **No Manual SQL Exports:** Never use "Export SQL" in phpMyAdmin to share changes. Use Laravel Migrations.

---

## 2. GitHub & Branching Strategy

We use a simplified **GitFlow** model:

*   **`main` branch:** The stable, production-ready version. Only the Team Lead merges into this.
*   **`dev` branch:** The primary integration branch. Everyone merges their features here.
*   **`feature/[name]` branches:** Individual branches for specific tasks (e.g., `feature/voting-sp`, `feature/analytics-view`).

### **Rules for Pull Requests:**
*   Code must be tested locally.
*   New database changes must include a Migration file.
*   At least one other member must review the PR before merging to `dev`.

---

## 3. The Migration-Based DB Sync

This is how we avoid "Database Out of Sync" errors:

1.  **Member A** creates a migration: `php artisan make:migration create_audit_logs_table`.
2.  **Member A** writes the SQL/Schema and pushes to GitHub.
3.  **Member B** pulls the code: `git pull origin dev`.
4.  **Member B** runs: `php artisan migrate`.
5.  **Result:** Member B's database now exactly matches Member A's.

### **Handling Procedures & Triggers in Migrations:**
Since Laravel's Blueprint doesn't support complex triggers/procs, we use `DB::unprepared()`:

```php
public function up() {
    DB::unprepared('
        CREATE TRIGGER trg_audit_votes ...
    ');
}
```

---

## 4. Naming Conventions

*   **Tables:** Snake_case, plural (e.g., `voter_profiles`).
*   **Columns:** Snake_case, descriptive (e.g., `is_voted`).
*   **Stored Procs:** `sp_[action]` (e.g., `sp_cast_ballot`).
*   **Triggers:** `trg_[action]` (e.g., `trg_audit_vote`).
*   **Views:** `vw_[description]` (e.g., `vw_election_results`).
*   **Indexes:** `idx_[columns]` (e.g., `idx_user_election`).
