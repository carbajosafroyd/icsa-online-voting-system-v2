# 🎓 Advanced Database Concept Assignments

To ensure every team member can pass the final defense, each person must "own" one advanced database concept. Below is the division of labor based on the remaining requirements of the `IT223` course.

---

## 👨‍💻 Member 1: The Lead (YOU)
**Owned Concept:** Stored Procedures & Transaction Management
*   **Feature:** `sp_cast_ballot`
*   **Goal:** Demonstrate how ACID properties (Atomicity, Consistency, Isolation, Durability) protect the voting process.
*   **Defense Key:** Explain the `START TRANSACTION` and `lockForUpdate()` (Pessimistic Locking) logic.

## 👨‍💻 Member 2: The Security Guardian (Co-Dev)
**Owned Concept:** Database Triggers & Audit Logging
*   **Feature:** `trg_after_vote_insert`
*   **Goal:** Demonstrate Database-level security and forensic logging.
*   **Defense Key:** Explain why logging at the trigger level is safer than logging at the Laravel/Application level.

## 👨‍💻 Member 3: The Results Architect
**Owned Concept:** Real-time Aggregation Views
*   **Feature:** `vw_election_results`
*   **Goal:** Create a view that joins Candidates, Users, Positions, and Elections to show current standings.
*   **Defense Key:** Explain how Views abstract away 4-table joins so the frontend only needs one simple query.

## 👨‍💻 Member 4: The Analytics Architect
**Owned Concept:** Demographic Analytics Views
*   **Feature:** `vw_voter_turnout`
*   **Goal:** Create a view that calculates voting percentages grouped by Course, Year Level, and Section.
*   **Defense Key:** Explain the use of Aggregate Functions (`COUNT`, `SUM`) and `GROUP BY` to provide Business Intelligence (BI).

## 👨‍💻 Member 5: The Optimization Lead
**Owned Concept:** Indexing & Data Lifecycle (Archiving)
*   **Feature:** Composite Indexes & `sp_archive_election`
*   **Goal:** Ensure peak performance via Indexing and maintain a lean database via historical archiving.
*   **Defense Key:** Explain "Query Execution Plans" and why we move old data to archive tables to prevent system slowdowns.

---

## 🛠️ Updated Task List

| Member | Database Task | Application (Laravel/Vue) Task |
| :--- | :--- | :--- |
| **Member 1 (You)** | `sp_cast_ballot` (Transactions) | Build the "Vote Casting" Flow |
| **Member 2** | Audit Triggers (Security) | Build the "Security Audit" Dashboard |
| **Member 3** | `vw_election_results` | Build the "Live Standings" Page |
| **Member 4** | `vw_voter_turnout` | Build the "Turnout Analytics" Charts |
| **Member 5** | Indexing & Archiving | Build "Voter Management" & "History" |

---

## 💡 Lead’s Guidance for the Defense
Tell your team: *"In the defense, the teacher will ask 'What is your contribution?'. You shouldn't just say 'I built the UI.' You must say 'I implemented the **Analytical Views** to provide real-time Business Intelligence to the school administrators'."*
