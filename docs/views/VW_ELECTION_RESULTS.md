# 📊 Database View: `vw_election_results`

## 📖 Overview
The `vw_election_results` view is a critical component of the reporting layer. It abstracts the complexity of joining multiple tables (Elections, Positions, Candidates, and Users) into a flattened structure, providing real-time standings and ranking logic directly at the database level.

---

## 🛠️ Technical Implementation

### **SQL Definition**
```sql
CREATE VIEW vw_election_results AS
SELECT 
    e.id AS election_id,
    e.title AS election_title,
    e.is_active AS election_is_active,
    e.end_datetime AS election_end_date,
    p.id AS position_id,
    p.name AS position_name,
    c.id AS candidate_id,
    u.name AS candidate_name,
    u.photo AS candidate_photo,
    c.partylist,
    c.course,
    c.year_level,
    c.votes_count AS total_votes,
    RANK() OVER (
        PARTITION BY p.id 
        ORDER BY c.votes_count DESC, u.name ASC
    ) AS current_rank
FROM candidates c
JOIN users u ON c.user_id = u.id
JOIN positions p ON c.position_id = p.id
JOIN elections e ON c.election_id = e.id;
```

---

## 🚀 Why This Matters (Defense Highlights)

### **1. Performance Optimization**
Instead of the Laravel application loading thousands of `Vote` models and grouping them in PHP memory, the database performs the aggregation. By pulling from the `candidates.votes_count` column (which is updated via triggers), the view remains lightning-fast even with millions of voters.

### **2. Encapsulated Business Logic**
The logic for "who is winning" (including tie-breaking by name) is defined once in the database. This ensures that the Admin Dashboard, the Voter App, and the Public Results page all show the exact same standings without duplicating code.

### **3. Clean Abstraction**
The Laravel developer only needs to query `SELECT * FROM vw_election_results`. This keeps the application code clean and focused on the UI, rather than complex relational algebra.

### **4. Real-Time Ranking**
Utilizing the SQL `RANK()` window function allows the system to determine the "Current Rank" dynamically. This is much more efficient than calculating ranks manually in a loop.

---

## 📋 Column Definitions

| Column | Type | Description |
|--------|------|-------------|
| `election_id` | INT | Unique ID of the election. |
| `election_title` | VARCHAR | Display name of the election. |
| `election_is_active`| BOOLEAN | 1 for current, 0 for historical. |
| `position_name` | VARCHAR | e.g., "President", "Senator". |
| `candidate_name` | VARCHAR | Full name of the candidate. |
| `total_votes` | INT | Cached vote count from `candidates` table. |
| `current_rank` | INT | Calculated rank per position (1 = Leader). |
