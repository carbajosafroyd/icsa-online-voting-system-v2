# 🧪 Testing Guide: Voting Engine

> **How to verify that `sp_cast_ballot` and the unique index actually work**

---

## Prerequisites

Make sure your database is freshly migrated and seeded:

```bash
php artisan migrate:fresh --seed
```

After seeding, your database should have:
- **Election #1:** "ICSA Student Council Elections 2026" (`is_active = 1`)
- **Positions:** President (id:1, max_sel:1), Vice President (id:2, max_sel:1)
- **Candidates:** id:1 (President), id:2 (President), id:3 (Vice President)
- **Voters:** user_id 2–6 (all with `has_voted = 0`)

---

## Test 1: Verify the SP and Index Exist

Open **phpMyAdmin** (http://localhost/phpmyadmin) or the MySQL CLI, select your database, and run:

```sql
-- Check if the stored procedure exists
SHOW PROCEDURE STATUS WHERE Db = 'icsa_online_voting_system_v2' AND Name = 'sp_cast_ballot';

-- Check if the unique index exists
SHOW INDEX FROM votes WHERE Key_name = 'unique_vote_per_user_position';
```

✅ **Expected:** Both queries return results (not empty).

---

## Test 2: Happy Path — Cast a Valid Ballot

This simulates voter `user_id = 2` voting for President (candidate 1) and Vice President (candidate 3):

```sql
-- Cast a ballot: user 2 votes in election 1
-- Ballot string: "positionId:candidateId,positionId:candidateId"
CALL sp_cast_ballot(2, 1, '1:1,2:3');
```

✅ **Expected:** No error. The procedure completes silently.

**Verify the results:**

```sql
-- Check votes were inserted
SELECT * FROM votes WHERE user_id = 2;

-- Check voter is marked as voted
SELECT has_voted FROM voter_profiles WHERE user_id = 2;

-- Check candidate vote counts increased
SELECT id, votes_count FROM candidates WHERE id IN (1, 3);

-- Check audit log was created (by the trigger)
SELECT * FROM vote_audit_logs WHERE user_id = 2;
```

✅ **Expected:**
- 2 rows in `votes` (one for President, one for VP)
- `has_voted = 1`
- `votes_count = 1` for candidates 1 and 3
- 1 row in `vote_audit_logs` with action = "VOTED"

---

## Test 3: Double Vote Rejection — Same User Tries Again

```sql
-- Try to vote again as user 2 (who already voted)
CALL sp_cast_ballot(2, 1, '1:2,2:3');
```

❌ **Expected Error:**
```
ERROR 1644 (45000): You have already cast your ballot.
```

**Verify nothing changed:**

```sql
-- Should still be only 2 votes (not 4)
SELECT COUNT(*) AS total_votes FROM votes WHERE user_id = 2;
```

✅ **Expected:** `total_votes = 2` (unchanged)

---

## Test 4: Inactive Election Rejection

```sql
-- Deactivate the election first
UPDATE elections SET is_active = 0 WHERE id = 1;

-- Try to vote as a new user (user 3, who hasn't voted yet)
CALL sp_cast_ballot(3, 1, '1:1,2:3');
```

❌ **Expected Error:**
```
ERROR 1644 (45000): This election is not currently active.
```

```sql
-- Re-activate the election for remaining tests
UPDATE elections SET is_active = 1 WHERE id = 1;
```

---

## Test 5: Invalid Candidate for Position

```sql
-- Candidate 3 is a VP candidate, try to vote them for President (position 1)
CALL sp_cast_ballot(3, 1, '1:3');
```

❌ **Expected Error:**
```
ERROR 1644 (45000): Invalid candidate for this position.
```

---

## Test 6: Unique Constraint (Direct INSERT Bypass Test)

This tests the "last line of defense" — what happens if someone tries to bypass the SP entirely:

```sql
-- First, let user 4 vote normally
CALL sp_cast_ballot(4, 1, '1:1,2:3');

-- Now try to directly INSERT a duplicate vote (bypassing the SP)
INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
VALUES (4, 1, 1, 1, NOW(), NOW());
```

❌ **Expected Error:**
```
ERROR 1062 (23000): Duplicate entry '4-1-1-1' for key 'unique_vote_per_user_position'
```

✅ The database itself blocked the duplicate — the unique index works as the safety net.

---

## Test 7: Transaction Rollback (Partial Ballot Prevention)

This verifies that if ANY part of the ballot fails, the ENTIRE ballot is cancelled:

```sql
-- User 5 tries to submit a ballot with a valid first vote but invalid second vote
-- Candidate 999 doesn't exist
CALL sp_cast_ballot(5, 1, '1:1,2:999');
```

❌ **Expected Error:** #1644 - Invalid candidate for this position.

**Verify NO partial data was saved:**

```sql
-- User 5 should have ZERO votes (the valid first vote was rolled back)
SELECT COUNT(*) AS total_votes FROM votes WHERE user_id = 5;

-- User 5 should still be has_voted = 0
SELECT has_voted FROM voter_profiles WHERE user_id = 5;
```

✅ **Expected:** `total_votes = 0`, `has_voted = 0` — atomicity confirmed!

---

## Test 8: Full Reset and UI Test

After running the SQL tests above, reset everything for UI testing:

```bash
php artisan migrate:fresh --seed
```

Then:
1. Start the app: `php artisan serve` + `npm run dev`
2. Log in as a voter (check your seeder for credentials)
3. Go to the voting page
4. Submit a ballot → should redirect to receipt page ✅
5. Try to vote again → should show error message ✅

---

## Quick Reference: Error Messages from the SP

| Scenario | Error Message |
|----------|--------------|
| No voter profile | `Voter profile not found. Please contact the administrator.` |
| Already voted (flag) | `You have already cast your ballot.` |
| Already voted (votes table) | `You have already voted in this election.` |
| Election not found | `Election not found.` |
| Election inactive | `This election is not currently active.` |
| Wrong position for election | `Invalid position for this election.` |
| Wrong candidate for position | `Invalid candidate for this position.` |
| Too many picks for position | `Maximum candidate selection exceeded for a position.` |
