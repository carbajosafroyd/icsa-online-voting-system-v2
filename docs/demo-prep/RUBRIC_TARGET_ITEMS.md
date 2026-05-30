# 🏆 Rubric "Target Items" Master Guide

This guide ensures you hit the three "tricky" rubric items: **Foreign Key Constraints**, **Query Optimization**, and **Website Template Migration**.

---

## 🏗️ 1. Foreign Key Constraints (Integrity Proof)
**Target:** Show that the database is "Self-Protecting."

### **The Demo Step:**
1.  Open **phpMyAdmin**.
2.  Go to the `elections` table.
3.  Attempt to delete the **Active Election** (which has votes/candidates).
4.  **The Result:** MySQL will block the deletion with a red error box.

### **The Script:**
> *"One of our core requirements was Foreign Key Constraints. We didn't just link tables; we enforced strict **Referential Integrity**. Notice that when I try to delete this election, the database blocks me. This is our 'ON DELETE RESTRICT' policy, ensuring we never have 'orphaned' votes or data corruption. The database itself is the guardian of our election history."*

---

## ⚡ 2. Query Optimization (Performance Proof)
**Target:** Show that you understand "Execution Plans."

### **The Demo Step:**
1.  Open the **SQL Tab** in phpMyAdmin.
2.  Type: `EXPLAIN SELECT * FROM vw_voter_turnout;`
3.  **Point at the `key` and `type` columns.**

### **The Script:**
> *"For Query Optimization, we analyzed our most frequent queries—specifically our Analytics View. Before optimization, this was a slow 'Full Table Scan' (Type: ALL). By implementing a **Composite Index** on Course, Year, and Section, we transformed this into an 'Index Scan.' The database now pre-sorts the data, making our Business Intelligence dashboard load instantly even with 10,000 students."*

---

## 🎨 3. Website Template Migration (Dynamic Transition)
**Target:** Show the transition from "Static Design" to "Database-Driven App."

### **The Demo Step:**
1.  Show the **Admin Dashboard** and edit an Election Title (e.g., add "OFFICIAL" to the end).
2.  Immediately open the **Voter Login** or **Voter Dashboard**.
3.  Show the title has changed.

### **The Script:**
> *"Finally, we performed a full Website Template Migration. We took a modern Vue/Inertia design and fully integrated it with our relational engine. Instead of static HTML pages, our system uses **Dynamic Data Rendering**. Every piece of content—from the election deadlines to the candidate platforms—is retrieved via the database, allowing us to manage the entire institutional lifecycle from a single administrative point."*

---

## 🎓 Final Technical Vocab Recap for Froyd:
*   **Referential Integrity:** The state where all foreign keys are valid.
*   **Disk I/O:** The speed at which the DB reads from the hard drive (we reduced this!).
*   **Data Consistency:** Ensuring data is the same across all views.
*   **Asynchronous Rendering:** How Inertia/Vue updates the page without refreshing (part of the migration).
