# 📄 Documentation: `sp_archive_election` (Stored Procedure)

> **"Data Warehousing and Historical Archiving for Sustainable Systems."**

This documentation serves as a technical manual and defense guide for the `sp_archive_election` stored procedure. It demonstrates mastery of **Data Lifecycle Management**, **Transaction Atomicity**, and **Database Performance Optimization**.

---

## 1. Executive Summary
The `sp_archive_election` procedure is a critical component of the **ICSA Online Voting System**. Its purpose is to transition an election from an "Active" state to a "Historical" state by moving millions (potentially) of vote records from the high-traffic `votes` table into a specialized `votes_history` table.

### **Why this is an "Advanced" Feature:**
*   **Data Warehousing:** It separates transactional data from historical data.
*   **Lifecycle Management:** It prevents the database from slowing down over years of use (preventing table bloat).
*   **Engine-Level Logic:** It performs complex migration entirely within the MySQL engine, reducing network overhead.

---

## 2. Technical Specification

| Property | Value |
| :--- | :--- |
| **Name** | `sp_archive_election` |
| **Input Parameters** | `p_election_id INT` (The unique ID of the election to archive) |
| **Transaction Level** | `READ COMMITTED` |
| **Error Handling** | Custom `EXIT HANDLER` with `SIGNAL SQLSTATE '45000'` |
| **Integrity** | ACID Compliant (Atomicity, Consistency, Isolation, Durability) |

---

## 3. Transaction Logic Flow

The procedure follows a strictly sequential and defensive logic flow:

1.  **Validation Check:**
    *   Verifies the election exists.
    *   Ensures `is_active = 0`. You cannot archive an ongoing election.
    *   Ensures `is_archived = 0`. Prevents double-migration.
2.  **Atomic Move (`INSERT INTO ... SELECT`):**
    *   Copies all records from `votes` to `votes_history`.
    *   Preserves the original `voted_at` timestamp.
3.  **Clean Up:**
    *   Deletes the records from the primary `votes` table.
4.  **Status Update:**
    *   Updates the `elections` table to set `is_archived = 1`.
5.  **Commit:**
    *   Finalizes the changes. If any step above fails, the `ROLLBACK` handler undoes every change, leaving the data untouched.

---

## 4. Academic "Defense" Script (Q&A)

**Q1: Why did you use a Stored Procedure instead of just deleting records in Laravel?**
> *"Sir/Ma'am, we used a Stored Procedure to ensure **Atomicity**. In a production environment, an election might have 50,000 votes. Moving those records in PHP would be slow and risky. By doing it at the engine level, we guarantee that either all records move successfully or none do. This is a core part of ACID compliance."*

**Q2: What is the benefit of the `votes_history` table?**
> *"It fulfills the **Data Warehousing** pillar. By moving old votes to a separate table, we keep the primary `votes` table small and lean. This ensures that the 'Live Results' and 'Vote Casting' queries stay fast, even as the system ages over many years."*

**Q3: How do you handle errors during the archive process?**
> *"We implemented a custom **SQL Exception Handler**. If a database crash or integrity error occurs during the migration, the procedure triggers a `ROLLBACK` and throws a custom error message using `SIGNAL SQLSTATE`. This ensures the database never enters an inconsistent state."*

---

## 5. Related Database Schema

### **Table: `votes_history`**
This table acts as our "Archive Vault." Unlike the active `votes` table, this table does not have `ON DELETE CASCADE` foreign keys. This is intentional: even if a user is deleted from the system years later, their historical vote record remains for statistical accuracy.

### **Table: `elections`**
We added a persistent `is_archived` bit to this table. This acts as a logical gate for the UI, ensuring archived elections are "Read Only" across the entire application.
