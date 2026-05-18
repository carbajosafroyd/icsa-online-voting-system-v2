# 🚨 The 2-Week "War Room" Roadmap

We have a massive challenge: **14 days remaining**. In a real software company, this is called "Crunch Time." To succeed, we are pivoting from a slow educational pace to a high-speed execution model.

---

## 📅 Week 1: The "Engine" & Onboarding (Foundation)
**Goal:** Finalize the Advanced Database logic and get the team coding by Day 3.

*   **Days 1-2 (Lead Solo):** 
    *   **Stabilize Schema:** Finalize all migrations. Ensure Foreign Keys and Unique Indexes are perfect.
    *   **The "Big Three":** Implement the `sp_cast_ballot` procedure, `trg_audit_votes`, and the `vw_election_results`.
    *   **Seeders:** Update `DatabaseSeeder` so a single command (`php artisan migrate:fresh --seed`) creates a 100% working demo.
*   **Day 3 (Team Kickoff):** 
    *   **The "One-Hour Setup":** Use GitHub Desktop to clone the repo on everyone's machine. Run the seeder.
    *   **Task Assignment:** Hand out the "CRUD" tasks (Admin panels).
*   **Days 4-7 (Parallel Dev):**
    *   Members build the UIs for Candidates, Positions, and Announcements.
    *   You (Lead) review PRs every night.

---

## 📅 Week 2: Integration & Defense (Polishing)
**Goal:** Connect the UI to the "Engine" and prepare for the presentation.

*   **Days 8-10 (Integration):** 
    *   Replace standard Eloquent saves with `CALL sp_cast_ballot` in the Voting Controller.
    *   Connect the Admin Dashboard to the `vw_election_results` View for real-time charts.
*   **Days 11-12 (Bug Squashing):** 
    *   Intensive manual testing. Try to "break" the system (double-voting, invalid IDs).
    *   Fix CSS/UI glitches.
*   **Days 13-14 (The Showdown):**
    *   **Technical Writing:** Finalize the documentation for the instructor.
    *   **Rehearsal:** 3 full run-throughs of the presentation. Every member must explain one DB concept.

---

## 🛠️ The "Leader's Checklist" for GitHub Desktop
Since you are using GitHub Desktop, teach them this specific loop:
1.  **Fetch Origin:** Check for your updates.
2.  **Pull:** Get the latest code.
3.  **Run Migrations:** `php artisan migrate` (Do this every time they pull!).
4.  **Work:** Do their task.
5.  **Commit:** Clear message (e.g., "Added candidate delete button").
6.  **Push:** Send to GitHub.
7.  **PR:** Create the Pull Request on the web.
