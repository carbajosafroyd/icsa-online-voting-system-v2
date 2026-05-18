# 📝 Index Documentation: `unique_vote_per_user_position`

> **Prepared for:** Oral Defense / Panel Q&A  
> **Subject:** Advanced Database Systems  
> **Component:** Voting Integrity — Unique Constraint Safety Net

---

## 1. What Is This?

A **composite unique index** on the `votes` table that prevents any duplicate vote from being physically stored in the database — regardless of what the application code does.

```sql
UNIQUE KEY `unique_vote_per_user_position` (
    `user_id`,
    `election_id`,
    `position_id`,
    `candidate_id`
)
```

---

## 2. Why Do We Need It?

### The Problem: Defense in Depth

Our stored procedure (`sp_cast_ballot`) already prevents duplicate votes using:
1. `SELECT ... FOR UPDATE` locking
2. `has_voted` flag check
3. Per-election `votes` table check

So why add a unique index on top of all that?

**Because software has bugs.** If a future developer modifies the stored procedure and accidentally introduces a logic error, or if someone bypasses the SP entirely and inserts directly into the `votes` table, this constraint acts as the **absolute last line of defense**.

| Layer | What It Catches | Can It Be Bypassed? |
|-------|----------------|---------------------|
| Laravel validation | Malformed requests | Yes — via direct API calls |
| Stored procedure checks | Business rule violations | Yes — via direct SQL access |
| **Unique constraint** | **Exact duplicate rows** | **No — enforced by the MySQL engine itself** |

The unique index is the only layer that **cannot** be bypassed by any application code. It is enforced at the storage engine level by InnoDB.

---

## 3. How Does It Work?

### The Composite Key

The index covers **four columns together**:

```
(user_id, election_id, position_id, candidate_id)
```

This means the database allows:
- ✅ User 1 votes for Candidate A in Position "President" — **allowed**
- ✅ User 1 votes for Candidate B in Position "Senator" — **allowed** (different position)
- ✅ User 1 votes for Candidate A AND Candidate B in Position "Senator" — **allowed** (different candidates, when `max_selection > 1`)
- ❌ User 1 votes for Candidate A in Position "President" **twice** — **REJECTED by MySQL**

### What Happens on Duplicate?

When a duplicate `INSERT` is attempted, MySQL raises this error:

```
ERROR 1062 (23000): Duplicate entry '1-1-1-5' for key 'unique_vote_per_user_position'
```

The stored procedure's `EXIT HANDLER` catches this, runs `ROLLBACK`, and the entire ballot is cancelled. No partial data is saved.

---

## 4. Why These Four Columns?

**Why not just `(user_id, election_id)`?**  
Because a student casts multiple votes — one for each position (President, Vice President, Senator, etc.). The constraint must allow multiple rows per user per election.

**Why not just `(user_id, election_id, position_id)`?**  
Because some positions have `max_selection > 1`. For example, a "Senator" position might allow picking 3 candidates. The constraint must allow multiple candidates per position.

**Why `(user_id, election_id, position_id, candidate_id)`?**  
This is the narrowest valid constraint. It prevents voting for the **same candidate twice** in the same position, while allowing all legitimate multi-vote scenarios.

```
Example — Senator position (max_selection = 3):

✅ INSERT (user=1, election=1, position=3, candidate=10)  -- 1st senator pick
✅ INSERT (user=1, election=1, position=3, candidate=11)  -- 2nd senator pick
✅ INSERT (user=1, election=1, position=3, candidate=12)  -- 3rd senator pick
❌ INSERT (user=1, election=1, position=3, candidate=10)  -- DUPLICATE! Rejected.
```

> **Note:** The `max_selection` limit (e.g., "only pick 3 senators") is NOT enforced by this index — that's the stored procedure's job. The index only prevents exact duplicate rows. They are complementary.

---

## 5. Performance Benefit (Bonus)

Beyond preventing duplicates, a unique index also **speeds up queries** that search by these columns. For example:

```sql
-- This query is now index-assisted (fast):
SELECT COUNT(*) FROM votes
WHERE user_id = 1 AND election_id = 1;
```

The stored procedure uses this exact query pattern in Step 2 (checking if the user already voted). With the index, MySQL can find the answer using a **B-Tree index lookup** instead of scanning the entire table.

---

## 6. Potential Panel Questions & Answers

**Q: Why not use a PRIMARY KEY for this?**  
A: The `votes` table already has an auto-increment `id` as its primary key, which is used for relationships (e.g., the audit trigger references `vote_id`). A composite unique index serves the same uniqueness purpose without replacing the primary key.

**Q: Does this index slow down INSERT operations?**  
A: Minimally. InnoDB needs to check the index on each insert, but with only 4 integer columns, the B-Tree lookup is O(log n) — negligible even with thousands of votes. The integrity guarantee far outweighs the microsecond cost.

**Q: What if we need to allow a student to change their vote?**  
A: The current system design does not allow vote changes (ballots are final). If this were needed, we would add a `DELETE` step before re-inserting, which the unique index would allow since the old row is removed first.

**Q: Is this the same as a CHECK constraint?**  
A: No. A `CHECK` constraint validates column values (e.g., "votes_count must be >= 0"). A `UNIQUE` constraint validates uniqueness across rows. They serve different purposes. MySQL 8.0+ supports both.

---

## 7. File Location

```
database/migrations/indexes/
└── 2026_05_19_000001_add_unique_constraint_to_votes_table.php
```

The index is deployed via `php artisan migrate`. To remove it: `php artisan migrate:rollback` (calls `dropUnique('unique_vote_per_user_position')`).

---

## 8. How to Verify It Exists

Run this query in MySQL to confirm the index is active:

```sql
SHOW INDEX FROM votes WHERE Key_name = 'unique_vote_per_user_position';
```

Expected output should show 4 rows (one per column in the composite index), all with `Non_unique = 0` (meaning it enforces uniqueness).
