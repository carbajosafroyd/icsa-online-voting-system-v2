# 🛡️ Database Leadership & Schema Evolution

As the Database Architect, you are the "Guardian of Truth." Your goal is to ensure the database is logically perfect and operationally secure.

---

## 1. Leading Schema Discussions
When a teammate says "We need to add a feature to X," your first question should always be: **"How does this change the ERD?"**
*   Ask them to draw it on a whiteboard or paper first.
*   Discuss the relationship (1:1, 1:N, N:M).
*   Discuss the Data Types (e.g., "Should this be a STRING or an ENUM?").

---

## 2. Reviewing Teammates' Migrations
When you receive a PR with a new migration, check for:
1.  **Nullable vs. Not Null:** Did they make a column nullable when it shouldn't be?
2.  **Foreign Key Constraints:** Is every ID properly constrained?
3.  **Indexing:** Will this column be searched often? If yes, it needs an index.
4.  **Naming:** Does the migration follow our `Snake_case` plural standard?

---

## 3. Organizing Stored Procedures & Triggers
Since these aren't standard Laravel files, organize them in a dedicated folder:
`database/sql/procedures/`
`database/sql/triggers/`
`database/sql/views/`

*   **Tip:** Keep the raw `.sql` code in these folders so they are easy to read. Your Migrations will simply "Load" these files using `file_get_contents()`.

---

## 4. Testing Database Integrity
You should create a "Destruction Test" (Manual or Automated):
1.  **Duplicate Vote Test:** Try to manually insert a duplicate vote via phpMyAdmin. If the DB allows it, your unique index is broken.
2.  **Orphan Test:** Try to delete a candidate who has 10 votes. If the DB allows it (and deletes the votes without a trace), your `ON DELETE CASCADE` might be too aggressive. You might want `ON DELETE RESTRICT` instead.
3.  **Concurrent Stress Test:** Have two people click "Vote" for the same person at the same time to see if your `FOR UPDATE` locking works.

---

## 5. Safe Schema Evolution
If the team has already run a migration and you need to change a column:
*   **BAD:** Editing the existing migration file.
*   **GOOD:** Creating a new migration named `alter_table_x_change_column_y`.
*   **BEST:** If still in early development, announce a "Global Reset," everyone runs `migrate:fresh`, and you clean up the old migration files. **Only do this with team agreement.**
