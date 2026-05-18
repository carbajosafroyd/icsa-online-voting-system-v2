# 📊 Business Intelligence & Analytics

A key requirement of an **Advanced Database System** is the ability to derive insights from data, not just store it.

---

## 1. Data Warehousing Strategy

For a student project, we simulate a **Data Warehouse** by separating our "Active Transactional Data" from our "Historical Analytical Data".

### **Archiving Stored Procedure: `sp_archive_election`**
*   **Action:** Moves votes from the primary `votes` table to a `votes_history` table once an election is officially "Closed".
*   **Technical Rationale:** Keeps the active tables small and high-performing, ensuring that the current voting process is never slowed down by data from 3 years ago.

---

## 2. Analytical Reporting Views

We build complex views that leverage SQL functions for Business Intelligence:

### **A. Voter Participation Heatmap**
`vw_turnout_by_section`
*   **Query Logic:** Joins `users` and `votes` grouped by `year_level` and `section`.
*   **BI Value:** Identifies which student sections have the lowest turnout, allowing admins to send targeted reminders.

### **B. Voting Velocity Analytics**
`vw_voting_velocity`
*   **Query Logic:** Uses `DATE_FORMAT(created_at, '%H')` to group votes by hour.
*   **BI Value:** Shows "Peak Voting Hours" to help the IT department know when the server needs the most resources.

---

## 3. SQL Performance Tuning

To demonstrate **Query Optimization**, we will provide "Execution Plan" (EXPLAIN) reports in our final documentation.

*   **Before Indexing:** Show a sequential scan (slow).
*   **After Indexing:** Show an index seek (fast).
*   **Window Functions:** We will use `RANK() OVER (PARTITION BY position_id ORDER BY vote_count DESC)` to determine winners within the database logic itself.
