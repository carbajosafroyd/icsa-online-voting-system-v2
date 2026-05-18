# 🏗️ Database Architecture & Design

## 1. Entity Relationship Design (ERD)

The system follows a strict Relational model. To demonstrate **Advanced Relational Design**, we prioritize normalization and data integrity constraints.

### **Core Entities & Relationships**
*   **Users (1 : 1) VoterProfiles**: Every user has a profile containing BSIT/BSIS specific metadata.
*   **Elections (1 : N) Positions**: An election contains multiple positions (President, VP).
*   **Positions (1 : N) Candidates**: Multiple candidates can run for one position.
*   **Users (1 : N) Votes**: A voter casts multiple votes (one per position).
*   **Elections (1 : N) Votes**: Votes are scoped to an election for easy archiving.

---

## 2. Normalization Strategy
The database is designed to **3rd Normal Form (3NF)**:
1.  **1NF:** All attributes are atomic. No multi-valued attributes (e.g., student ID is unique).
2.  **2NF:** No partial dependencies. All non-key attributes are fully functional dependent on the Primary Key.
3.  **3NF:** No transitive dependencies. (e.g., Department name is not stored in the `users` table; only a `department_id` would be used if we scaled further).

---

## 3. Advanced Indexing Strategy

Indexing is the difference between a system that works and a system that **scales**. We use two types of indexes:

### **A. Primary & Foreign Key Indexes**
*   MySQL automatically indexes Primary Keys (Clustered Index) and Foreign Keys. This ensures rapid JOIN operations between `votes`, `candidates`, and `users`.

### **B. Composite Unique Indexes (Data Integrity)**
We implement a **Composite Unique Index** on the `votes` table:
```sql
ALTER TABLE votes ADD UNIQUE INDEX idx_voter_election_position (user_id, election_id, position_id);
```
*   **Technical Rationale:** This is our primary defense against double-voting. It forces the database engine to guarantee that a specific user can only have one entry for a specific position in a specific election. This is faster and more secure than checking with a `SELECT` query in PHP.

### **C. Performance Indexes**
```sql
CREATE INDEX idx_vote_tally ON votes (election_id, candidate_id);
```
*   **Technical Rationale:** Optimizes the `GROUP BY` clause used in result tallying views.

---

## 4. Integrity Constraints

We use strict **InnoDB** constraints to prevent orphaned records (Data Corruption):
*   **ON DELETE RESTRICT:** We prevent deleting an Election if votes have already been cast. This preserves the "Audit Trail".
*   **ON DELETE CASCADE:** When a User is deleted, their associated profile is removed automatically.
*   **CHECK Constraints:** (Where supported) used to ensure `start_date < end_date`.
