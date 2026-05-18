# ⚡ The Lead's First 48 Hours: The Stabilization Phase

As the leader, you must "Clear the Path" before the team arrives. If you don't do these tasks first, your teammates will get stuck, and you will spend all your time fixing their local environments instead of coding.

---

## 🕒 Hour 1-4: Repository Stabilization
**Goal:** Make the project "Clone-and-Play" ready.

1.  **[ ] Branching Setup:** 
    *   Create a `develop` branch from `main`. 
    *   Set `develop` as the **default branch** on GitHub.
    *   Tell your team: "We work on `develop`, never on `main`."
2.  **[ ] The "Golden" Seeder:**
    *   Update `DatabaseSeeder.php` to include:
        *   `ApprovedStudentsSeeder`
        *   An Admin User account.
        *   The **Hybrid Voter Accounts** (Create 5 Users from the Approved list automatically).
3.  **[ ] README Overhaul:**
    *   Write 5 clear steps to set up the project (Composer, NPM, .env, Migrate).
    *   Add a section: "Common Issues" (e.g., "Run `npm run dev` for styles").

---

## 🕒 Hour 5-12: The "Advanced" Core (Database First)
**Goal:** Build the features that satisfy your subject requirements.

1.  **[ ] The Indexing Migration:** 
    *   Create a migration to add `UNIQUE` constraints to `votes` (user+election+position) and `users` (student_id).
2.  **[ ] The "Voting Engine" (Stored Procedure):**
    *   Draft the `sp_cast_ballot` SQL. Even if you don't connect it to the UI yet, have the SQL ready in `database/sql/`.
3.  **[ ] The Audit Trigger:**
    *   Create the `vote_audit_logs` table and the `trg_audit_votes` trigger.

---

## 🕒 Hour 13-24: The "Developer Experience" (DX)
**Goal:** Simplify the code so beginners can understand it.

1.  **[ ] Create a "Template" Page:**
    *   Pick one simple CRUD (like Announcements). Ensure the Controller and Vue page are perfectly commented. 
    *   Tell your team: "If you need to build a new page, copy the Announcements page."
2.  **[ ] Standardize the .env:**
    *   Ensure `.env.example` has the correct `DB_DATABASE=icsa_voting` and other defaults.

---

## 🕒 Hour 25-48: The Team Kickoff (The "War Room")
**Goal:** Onboard the 5 members.

1.  **[ ] Setup Meeting:** 
    *   Sit with each member. Ensure they have **GitHub Desktop** connected.
    *   Ensure they can run `php artisan migrate --seed` and see the login page.
2.  **[ ] Assign "Sandboxed" Tasks:**
    *   Give them tasks that don't touch the core voting logic (e.g., "Customize the Dashboard UI", "Build the Positions Management UI").

---

## 💡 Why this order?
1.  **Stabilization** prevents 5 people from calling you because "The project won't start."
2.  **Advanced Core** ensures the "hardest" part (the subject requirements) is done by you early.
3.  **Onboarding** turns you from a "worker" into a "manager" so the project can move 5x faster.
