# 🚀 Advanced Feature Expansion: Phase 2 Plan

As the Technical Lead, you are now moving from the "Foundation" to "Feature Excellence." This plan outlines your new goals for Stored Procedures, Triggers, Views, and Indexing to ensure a perfect project defense.

---

## 👨‍💻 Stored Procedures: The Data Lifecycle (Lead's Task)
**Feature:** `sp_archive_election`
*   **The Logic:** 
    1.  Copy all data from `votes` for a specific `election_id` into a `votes_history` table.
    2.  Delete the original data from `votes`.
    3.  Mark the election as `is_archived = 1`.
*   **Archiving Strategy:** Manual One-Way Trigger.
    *   The Admin Dashboard will display an "Archive" button on closed election cards.
    *   Once clicked, data moves permanently to history. There is no "Un-archive" to keep the logic clean and robust.

---

## 👨‍💻 Triggers: User Activity & Security (Co-Dev's Task)
**Feature:** `trg_user_audit_log`
*   **The Logic:** 
    *   Create a trigger `BEFORE UPDATE` on the `users` and `voter_profiles` table.
    *   Log exactly what changed (e.g., `Old Email -> New Email`).
    *   Record who did it and the timestamp.
*   **Why it Matters:** This is **Forensic Auditing**. If a student claims their account was modified without permission, the database has the proof.

---

## 👨‍💻 Views: Business Intelligence Dashboard (Groupmate's Task)
**Feature:** `vw_voter_turnout` (Enhanced)
*   **The Logic:** 
    *   Add more columns to the view for filtering: `course`, `year_level`, `section`.
    *   Build a dedicated **Admin Analytics Page** using **Chart.js**.
    *   **Features:** Filter by Course, Year Level, and Section. Show "Participation Rate" as dynamic charts.
*   **Why it Matters:** This is **Real-time Analytics**. It transforms raw data into actionable insights for the school.

---

## 👨‍💻 Indexing: The "Under the Hood" Speed (New Goal)
Even though you don't have a plan for indexes yet, they are **mandatory** for this course. You should implement:
1.  **Composite Index on `voter_profiles`:** `(course, year_level, section)`.
    *   *Rationale:* This speeds up your new Analytics View filters and Chart.js data fetching.
2.  **Indexing on `votes`:** `(election_id, position_id)`.
    *   *Rationale:* Ensures that even as the `votes` table grows, the `sp_archive_election` stays lightning fast.


---

## 📅 Architecture & Orchestration Check

### **The "Two-Log" UI Design**
For the Audit Log page, you suggested a dropdown. This is perfect:
*   **Log A:** `Vote Audit` (Who voted and when).
*   **Log B:** `User Activity Audit` (Who changed their profile info).
*   **Technical Tip:** Store these in two separate tables so you can demonstrate different Trigger types (Insert vs. Update).

### **Election Archive UI**
*   Create a "History" tab in the Admin Panel.
*   When an admin clicks "Archive," call your `sp_archive_election`.
*   This keeps the main "Results" page clean, only showing the current year.

---

## 🧐 Questions to Improve our Plan:

1.  **Archive Strategy:** Do we want to allow users to *un-archive* an election, or is it a one-way move? (One-way is simpler and more realistic for a 2-week deadline).
2.  **Indexing Test:** Would you like me to help you generate a **Database Stress Test script**? You can use it to generate 5,000 dummy votes, then use `EXPLAIN` to show how much faster the system is with your new Indexes. This is a "Gold Medal" move for the defense.
3.  **User Logs:** Should we log failed login attempts too? (This would require a Stored Procedure call from the Controller instead of just a Trigger).
4.  **UI Library:** For the Analytics page, are you using a chart library like **Chart.js** or **ApexCharts**? If not, we should pick one so Squad 1 can start building the bars and pies.

**Shall we start by drafting the `sp_archive_election` logic for you?**
