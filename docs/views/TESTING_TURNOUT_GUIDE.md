# 🧪 Testing Guide: Voter Turnout View

> **How to verify that `vw_voter_turnout` accurately calculates participation rates.**

---

## Prerequisites

Make sure your database is freshly migrated and seeded:

```bash
php artisan migrate:fresh --seed
```

After seeding, your database should have:
- **Election #1:** "ICSA Student Council Elections 2026"
- **Registered Voters:** A mix of student profiles (BSIT, BSIS) across different Year Levels.
- **Votes:** 0 votes cast (Turnout should be 0.00% for all groups).

---

## Test 1: Verify View Structure

Open **phpMyAdmin** or the MySQL CLI and run:

```sql
-- Check if the view exists and is accessible
DESCRIBE vw_voter_turnout;

-- Check initial output
SELECT * FROM vw_voter_turnout;
```

✅ **Expected:** 
- The columns `election_id`, `election_title`, `course`, `year_level`, `total_eligible`, `total_voted`, and `turnout_percentage` are returned.
- `total_voted` should be 0 and `turnout_percentage` should be `0.00`.

---

## Test 2: Basic Turnout Calculation

Simulate a vote for a specific student (e.g., a BSIT 2nd Year student) and check if the percentage updates.

```sql
-- Let's say user_id 2 is BSIT 2nd Year. 
-- Cast a vote for them in Election 1.
INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
VALUES (2, 1, 1, 1, NOW(), NOW());

-- Check the view again
SELECT * FROM vw_voter_turnout WHERE course = 'BSIT' AND year_level = '2';
```

✅ **Expected:** 
- `total_voted` = 1
- `turnout_percentage` should reflect `(1 / total_eligible) * 100`. (e.g., if total_eligible is 8, percentage should be `12.50`).

---

## Test 3: The "Multiple Positions" Test (DISTINCT Check)

This is a critical test. Even if a user votes for multiple positions, they should only count as **one** voter toward turnout.

```sql
-- User 2 (who already voted for position 1) now votes for position 2 (VP)
INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
VALUES (2, 1, 2, 3, NOW(), NOW());

-- Check the view again
SELECT * FROM vw_voter_turnout WHERE course = 'BSIT' AND year_level = '2';
```

✅ **Expected:** 
- `total_voted` **STAYS AT 1**.
- `turnout_percentage` **STAYS THE SAME**.
- **Reason:** `COUNT(DISTINCT user_id)` prevents the "Ballot Inflation" bug.

---

## Test 4: The "Demographic Isolation" Test

Verify that a vote in one group (e.g., BSIT 2nd Year) does NOT affect the turnout of another group (e.g., BSIS 1st Year).

```sql
-- Register a new student in a different group
INSERT INTO users (name, email, password, role) VALUES ('Test BSIS', 'bsis@test.com', 'password', 'voter');
SET @new_user_id = LAST_INSERT_ID();
INSERT INTO voter_profiles (user_id, student_id, course, year_level, section) 
VALUES (@new_user_id, '2026-0001', 'BSIS', '1', 'A');

-- Check the view
SELECT * FROM vw_voter_turnout;
```

✅ **Expected:** 
- A new row appears for BSIS 1st Year.
- BSIS 1st Year has `total_voted = 0` and `turnout_percentage = 0.00`.
- BSIT 2nd Year remains at its previous percentage.

---

## Test 5: Multi-Election Support

Verify that the view correctly separates turnout data for different elections.

```sql
-- Create a second election
INSERT INTO elections (title, is_active, start_datetime, end_datetime) 
VALUES ('Special Election', 1, NOW(), DATE_ADD(NOW(), INTERVAL 7 DAY));
SET @election_2_id = LAST_INSERT_ID();

-- Check the view
SELECT * FROM vw_voter_turnout;
```

✅ **Expected:** 
- The view now shows rows for **both** elections.
- Turnout for 'Special Election' should be 0.00% for all groups, even if those students voted in Election 1.

---

## Test 6: Division by Zero Safety

Verify that if a group exists in `voter_profiles` but has no registered students (though unlikely in this schema), the view handles it safely. 
*Note: In our schema, a row in `voter_profiles` implies at least one student.*

---

## Quick Reference: Query for Admin Dashboard

Use this SQL snippet to get the data exactly as the Admin Dashboard would:

```sql
SELECT 
    course, 
    year_level, 
    total_eligible, 
    total_voted, 
    turnout_percentage 
FROM vw_voter_turnout 
WHERE election_id = 1 
ORDER BY course, year_level;
```
