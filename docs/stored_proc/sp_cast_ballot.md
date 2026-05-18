# 📝 Stored Procedure Documentation: `sp_cast_ballot`

> **Prepared for:** Oral Defense / Panel Q&A  
> **Subject:** Advanced Database Systems  
> **Component:** Voting Engine — Core Transaction Logic

---

## 1. What Is This?

`sp_cast_ballot` is a **MySQL Stored Procedure** that handles the entire vote submission process directly inside the database engine. Instead of writing all the voting logic in PHP (Laravel), we moved it into MySQL so the database itself enforces the rules.

### Why a Stored Procedure?

| Aspect | Without SP (Before) | With SP (After) |
|--------|---------------------|-----------------|
| **Where logic lives** | PHP controller (~100 lines) | MySQL engine (~180 lines SQL) |
| **Race condition protection** | None — two clicks = two votes | `SELECT ... FOR UPDATE` locks the voter row |
| **Atomicity** | PHP `DB::transaction` (app-level) | MySQL `START TRANSACTION` (engine-level) |
| **Validation bypass** | Possible via API tools (Postman) | Database rejects invalid data regardless |
| **Number of DB round-trips** | 6+ queries from PHP | 1 call: `CALL sp_cast_ballot(...)` |

---

## 2. How It Works (Step by Step)

```
CALL sp_cast_ballot(user_id, election_id, "1:5,2:12,3:8")
                                            │
                                            ▼
                                   "positionId:candidateId" pairs
```

### The Five Steps Inside the Procedure

#### Step 1: Lock the Voter Row (Pessimistic Locking)
```sql
SELECT has_voted INTO v_has_voted
FROM voter_profiles
WHERE user_id = p_user_id
FOR UPDATE;
```

**What `FOR UPDATE` does:** It places an **exclusive row-level lock** on this specific voter's profile row. If another request tries to execute the same procedure for the same user at the exact same time, it is **forced to wait** until the first request finishes (commits or rolls back).

**Why this matters:** This solves the **"Double-Click" problem**. Without this lock, if a student clicks the submit button twice rapidly, both requests could check `has_voted = 0` simultaneously, both pass the check, and both insert votes. With `FOR UPDATE`, the second request physically cannot read the row until the first request is done.

**Panel Question:** *"What type of locking is this?"*  
**Answer:** This is **Pessimistic Locking** — we assume a conflict might happen and prevent it before it starts. The alternative is Optimistic Locking (using version numbers), but pessimistic is safer for voting where we cannot afford even a single duplicate.

#### Step 2: Verify Voting Eligibility
```sql
-- Quick check using the convenience flag
IF v_has_voted = 1 THEN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'You have already cast your ballot.';
END IF;

-- Accurate per-election check (source of truth)
SELECT COUNT(*) INTO v_already_voted
FROM votes
WHERE user_id = p_user_id AND election_id = p_election_id;

IF v_already_voted > 0 THEN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'You have already voted in this election.';
END IF;
```

**Why two checks?** The `has_voted` flag is a **fast-path rejection** — it eliminates most re-vote attempts with a single column read from the already-locked row. The `votes` table query is the **per-election source of truth** — it's accurate even if the system supports multiple elections.

#### Step 3: Verify Election is Active
```sql
SELECT is_active INTO v_election_active
FROM elections WHERE id = p_election_id;

IF v_election_active = 0 THEN
    SIGNAL SQLSTATE '45000'
    SET MESSAGE_TEXT = 'This election is not currently active.';
END IF;
```

This ensures that even if someone crafts a direct API request after the election closes, the database rejects it.

#### Step 4: Parse and Validate Each Vote
```sql
-- The ballot string "1:5,2:12" is parsed in a WHILE loop
SET v_position_id = CAST(SUBSTRING_INDEX(v_pair, ':', 1) AS UNSIGNED);
SET v_candidate_id = CAST(SUBSTRING_INDEX(v_pair, ':', -1) AS UNSIGNED);
```

For each `position:candidate` pair, the procedure validates:
1. **Position belongs to this election** — prevents voting in wrong election's positions
2. **Candidate belongs to this position** — prevents voting a president candidate as senator
3. **`max_selection` not exceeded** — if a position allows only 1 pick, rejects a 2nd pick

Then it inserts the vote and updates the candidate's tally:
```sql
INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
VALUES (p_user_id, p_election_id, v_position_id, v_candidate_id, NOW(), NOW());

UPDATE candidates SET votes_count = votes_count + 1 WHERE id = v_candidate_id;
```

#### Step 5: Finalize
```sql
UPDATE voter_profiles SET has_voted = 1 WHERE user_id = p_user_id;
COMMIT;
```

The `has_voted` flag is updated as a **UI convenience** — the dashboard can quickly show "You already voted" without running a query against the `votes` table. The `COMMIT` makes all changes permanent and releases the row lock.

---

## 3. Error Handling

```sql
DECLARE EXIT HANDLER FOR SQLEXCEPTION
BEGIN
    ROLLBACK;
    RESIGNAL;
END;
```

**What this does:** If *any* SQL statement inside the procedure fails (constraint violation, deadlock, unexpected error), this handler:
1. **`ROLLBACK`** — undoes ALL changes made since `START TRANSACTION`. No partial ballots.
2. **`RESIGNAL`** — re-throws the error to the caller (Laravel) so it can display an error message.

**`SIGNAL SQLSTATE '45000'`** is the MySQL standard for raising custom application errors. The `'45000'` code means "unhandled user-defined exception." We attach descriptive `MESSAGE_TEXT` values that Laravel extracts and shows to the user.

---

## 4. ACID Properties Demonstrated

| Property | How It's Implemented |
|----------|---------------------|
| **Atomicity** | `START TRANSACTION` + `COMMIT` / `ROLLBACK` — all votes save or none do |
| **Consistency** | `SIGNAL` errors enforce business rules (active election, valid candidates, max selection) |
| **Isolation** | `SELECT ... FOR UPDATE` prevents concurrent transactions from seeing uncommitted data |
| **Durability** | After `COMMIT`, the votes are permanently written to InnoDB's redo log on disk |

---

## 5. MVCC (Multi-Version Concurrency Control)

**Panel Question:** *"Won't this stored procedure block the entire system while processing votes?"*

**Answer:** No. InnoDB uses **MVCC** — Multi-Version Concurrency Control. When `sp_cast_ballot` locks a voter's row and inserts votes, other users can still:
- View the Live Results dashboard
- Browse candidates
- Check their voting status

This is because InnoDB maintains **Undo Logs** — snapshots of previous versions of the data. Read-only queries (like the dashboard) access these snapshots instead of the actual rows being modified. So **reads never block writes, and writes never block reads**.

The only blocking that occurs is **write-write** on the *same voter's row* — which is exactly what we want (preventing the same student from voting twice simultaneously).

**Key Detail:** We didn't need to write any code for MVCC. It's the default behavior of InnoDB with the `REPEATABLE READ` isolation level (MySQL's default). We simply designed our stored procedure to work *with* InnoDB's architecture.

---

## 6. How Laravel Calls the Procedure

```php
// VotingController.php — store() method
$ballotString = "1:5,2:12,3:8"; // built from the form data

DB::statement('CALL sp_cast_ballot(?, ?, ?)', [
    $user->id,           // p_user_id
    $election->id,       // p_election_id
    $ballotString,       // p_ballot_string
]);
```

Laravel's job is now minimal:
1. Validate the HTTP request structure (JSON shape)
2. Build the ballot string from the form data
3. Call the stored procedure
4. Catch any `QueryException` and show the error message

All the **critical logic** — locking, validation, insertion — lives in MySQL where it cannot be bypassed.

---

## 7. Potential Panel Questions & Answers

**Q: Why not just use Laravel's `DB::transaction()`?**  
A: Laravel's transaction is application-level. It wraps multiple queries in a transaction, but between those queries, another PHP process could read stale data and bypass checks. The stored procedure executes atomically inside MySQL with row-level locking — there's no gap between "check" and "insert."

**Q: What happens if the server crashes mid-transaction?**  
A: MySQL automatically rolls back any uncommitted transaction. Because we use `START TRANSACTION` → `COMMIT`, if the crash happens before `COMMIT`, all changes are undone. InnoDB's Write-Ahead Logging (WAL) ensures durability.

**Q: Why use a comma-separated string instead of JSON?**  
A: `JSON_TABLE` requires MySQL 8.0+ and adds complexity. `SUBSTRING_INDEX` is a standard MySQL string function available in all versions. For a school voting system with ~10 positions per ballot, string parsing is simple and efficient.

**Q: Can an admin tamper with the procedure?**  
A: The procedure is created via a Laravel migration, which is version-controlled in Git. Any changes would show up in the commit history. Additionally, the audit trigger (`trg_after_vote_insert`) logs every vote insertion independently — even if the procedure is modified, the trigger's audit trail remains.

**Q: What's the difference between this and just adding a unique constraint?**  
A: Defense in depth. The unique constraint is the "last line of defense" — it catches bugs. But it only prevents exact duplicates. The stored procedure enforces *business rules* (active election, valid candidates, max selection limits) that a constraint cannot express. They work together.

---

## 8. File Location

```
database/migrations/stored_procedures/
└── 2026_05_19_000002_create_sp_cast_ballot.php
```

The procedure is deployed via `php artisan migrate` like any other migration. To remove it: `php artisan migrate:rollback` (calls `DROP PROCEDURE IF EXISTS sp_cast_ballot`).
