# 📽️ Final Presentation & Demo Scripting Guide

This guide ensures each member is a "Subject Matter Expert" for their assigned Database Concept. Following this structure guarantees we hit every target item in the **IT223 Rubrics**.

---

## 👥 Technical Division of Labor (The "Big Five")

### **1. Member 1: — Stored Procedures & Transactions**
*   **Target Items:** `sp_cast_ballot`, `sp_archive_election`, `Transaction Management`.
*   **The Demo:** 
    *   Show the **Voter Flow**: Cast a vote and explain how `sp_cast_ballot` ensures **Atomicity** (all or nothing).
    *   Show the **Archive Flow**: Click the "Archive" button and explain the **Data Lifecycle** logic inside the procedure.
*   **Keywords to use:** *Atomicity, ACID, String Parsing Loop, Row-Level Locking.*

### **2. Member 2: — Triggers & Security**
*   **Target Items:** `trg_after_vote_insert`, `trg_after_user_update`, `Audit Logging`.
*   **The Demo:** 
    *   Trigger an update (change a name/email) and show the `activity_logs` table populating automatically.
    *   Explain how triggers provide **immutable security** because they happen at the database level, not the app level.
*   **Keywords to use:** *Event-driven logic, Forensic Audit, Immutable Ledger, Data Integrity.*

### **3. Member 3:  — Aggregation Views**
*   **Target Items:** `vw_election_results`, `Complex Joins`.
*   **The Demo:** 
    *   Show the **Live Standings** page. 
    *   Explain how the view uses `RANK() OVER()` to calculate winners instantly without slow PHP loops.
*   **Keywords to use:** *Abstraction, Window Functions, Materialized Logic, Real-time Standings.*

### **4. Member 4:  — Demographic Views**
*   **Target Items:** `vw_voter_turnout`, `Business Intelligence`.
*   **The Demo:** 
    *   Show the **Turnout Analytics** page with Chart.js.
    *   Explain how the view uses `CROSS JOIN` and `GROUP BY` to ensure every section is represented (even those with 0 votes).
*   **Keywords to use:** *BI (Business Intelligence), Cross-Join Logic, Data Aggregation, Percentages.*

### **5. Member 5:  — Indexing & Performance**
*   **Target Items:** `Composite Indexes`, `Covering Indexes`, `Full-Text Search`.
*   **The Demo:** 
    *   **The "Killer" Move:** Show a screenshot of `EXPLAIN SELECT...`. 
    *   Explain how `idx_voter_demographics` and `idx_election_tally` speed up the system from a full table scan to an index seek.
*   **Keywords to use:** *Query Optimization, B-Tree, Index Seek vs Scan, Execution Plan.*

---

## 📅 Presentation Flow (OBS Scene Structure)

1.  **Scene 1: Introduction (Slide 1)** 
    *   Lead introduces the team and project title.
2.  **Scene 2: High-Level (Slides 2-3)**
    *   Brief overview of why this system was built (transition from manual/Google Forms).
3.  **Scene 3: The Technical Deep-Dive (Slide 4)**
    *   A high-speed summary of our "Advanced" features.
4.  **Scene 4: The Live Demo (Screen Recording)**
    *   **The Switch:** Lead shares screen.
    *   Each member talks while the Lead clicks through the UI.
    *   **Member 1** → **Member 2** → **Member 3** → **Member 4** → **Member 5**.

---

## 🎯 Rubric "Cheat Sheet" for the Lead
*   **English Only?** Yes. (Remind team to avoid Taglish/Native dialect).
*   **Thumbnail at Lower Right?** Yes. (Check OBS settings).
*   **Database Export included?** Yes. (Ensure `database.sql` is in the .zip).
*   **Project a day early?** Yes. (Aim for submission on the 13th day).

---

### 💡 Final Lead Architect's Tip:
When Member 1 and 2 demo the SP and Triggers, open the **phpMyAdmin SQL console** for 30 seconds to show the actual SQL code of the procedure. It makes the project look much more "Professional" and "Advanced" to see the raw database code.
