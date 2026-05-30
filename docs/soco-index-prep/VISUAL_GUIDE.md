# 🔍 Performance Visuals Guide (The "A+" Visual Evidence)

To demonstrate **Performance Engineering**, you must show the contrast between an unoptimized query and an optimized one.

---

## 🖼️ Visual 1: The "Composite Index" Proof
**Goal:** Show how multiple columns are bundled for speed.

1.  **Open the Index list** for the `voter_profiles` table.
2.  **Highlight the `idx_voter_demographics` row.**
3.  **The Talking Point:** 
    *"I want to highlight that this is a **Composite Index**. It doesn't just index the Course; it bundles Course, Year Level, and Section together. This allows the database to filter through three layers of demographics in a single operation, which is why our Turnout Analytics page loads so fast even with a large student population."*

---

## 🖼️ Visual 2: The "Execution Plan" (EXPLAIN)
**Goal:** Show the database's internal strategy.

1.  **Run the following query in the SQL console:**
    ```sql
    EXPLAIN SELECT * FROM voter_profiles WHERE course = 'BSIT' AND year_level = '1';
    ```
2.  **Highlight the `key` column showing `idx_voter_demographics`.**
3.  **The Talking Point:** 
    *"This is the 'Smoking Gun' of performance. The `EXPLAIN` command shows us that the database has chosen to use our index (`idx_voter_demographics`) instead of scanning the whole table. Notice the `rows` column—it shows it only looked at exactly the students in that section, rather than searching through thousands of unrelated records."*

---

## 🖼️ Visual 3: The "Full-Text Search" Proof
**Goal:** Show how we handle large text efficiently.

1.  **Show the `candidates` table structure.**
2.  **Point to the `FULLTEXT` type on the `idx_candidate_platform` index.**
3.  **The Talking Point:** 
    *"We didn't just optimize numbers; we optimized content. By using a **Full-Text Index**, we allow the system to perform complex keyword matching on candidate platforms without the heavy performance penalty of a standard text search."*
