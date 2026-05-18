# 🏗️ The Team Workflow: Git, Migrations, and Syncing

To collaborate without chaos, you must enforce a **Strict Workflow**. If you don't, your team will overwrite each other's code and break the database.

---

## 1. The Repository Structure
*   `main`: **Protected.** Only working, tested code lives here.
*   `develop`: The "melting pot." This is where features are merged for testing before hitting `main`.
*   `feature/feature-name`: Where the work happens.

---

## 2. The Database Workflow (The "Artisan" Way)
In a professional team, we **never** share `.sql` files. We use **Migrations** and **Seeders**.

### **Rule 1: Migrations are Immutable**
Once a migration is pushed to GitHub, **NEVER EDIT IT**. If you need to add a column, create a *new* migration.
*   *Why?* If you edit an old migration, your teammates' databases won't update when they run `php artisan migrate`.

### **Rule 2: The "Golden Command"**
Tell your team that if their DB feels "weird," run:
`php artisan migrate:fresh --seed`
*   **Warning:** This deletes all data. This is why we use **Seeders** to recreate "test data" (like admin accounts and sample elections) automatically.

---

## 3. The Professional PR (Pull Request) Flow
1.  **Branch:** Member creates `feature/voter-dashboard`.
2.  **Commit:** Frequent, small commits with clear messages.
3.  **Push:** Push to GitHub.
4.  **PR:** Create a Pull Request into `develop`.
5.  **Review:** **You (The Lead)** must review the code. Look for:
    *   Hardcoded values (bad).
    *   Missing DB constraints (bad).
    *   Missing comments (bad).
6.  **Merge:** Only merge once it passes your review.

---

## 4. Environment Syncing (The `.env` Strategy)
*   Keep `mysql` as the DB connection for everyone.
*   Standardize the DB name: `icsa_voting`.
*   Maintain a perfect `.env.example`. When you add a new API key or config, update `.env.example` immediately and tell the team to "update their .env".

---

## 5. Branch Naming Convention
*   `feature/desc` - New features.
*   `bugfix/desc` - Fixing broken things.
*   `docs/desc` - Updating readme or guide.
*   `db/desc` - Major schema changes.
