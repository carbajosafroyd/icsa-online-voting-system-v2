# 🧪 Testing Guide: Database Triggers

> **How to verify that the Audit Vote Log Trigger (`trg_after_vote_insert`) works correctly**

---

## Prerequisites

Make sure your database is freshly migrated and seeded:

```bash
php artisan migrate:fresh --seed
```

---

## Test 1: Verify the Trigger and Audit Table Exist

Open **phpMyAdmin** or the MySQL CLI and run:

```sql
-- Check if the trigger exists
SHOW TRIGGERS WHERE `Trigger` = 'trg_after_vote_insert';

-- Check if the audit log table exists
DESCRIBE vote_audit_logs;
```

✅ **Expected:** Both queries return results. The table should have columns like `election_title`, `student_id`, `course`, etc.

---

## Test 2: Trigger Activation (Audit Trail Creation)

This test verifies that casting a ballot automatically creates a forensic audit log.

```sql
-- Use user_id = 2 to cast a ballot via the Stored Procedure
-- This will insert multiple rows into the 'votes' table
CALL sp_cast_ballot(2, 1, '1:1,2:3');
```

**Verify the Audit Log:**

```sql
-- Check if exactly ONE audit record was created for this user/election
SELECT * FROM vote_audit_logs WHERE user_id = 2 AND election_id = 1;
```

✅ **Expected:** 
- A new row appears in `vote_audit_logs`.
- All analytical fields (`student_id`, `course`, `year_level`, `section`) are populated with the voter's data.
- The `action` is "VOTED".
- `election_title` matches "ICSA Student Council Elections 2026".

---

## Test 3: Ballot Consolidation (Prevention of Log Bloat)

The trigger is designed to log the **act of voting** once per election, even if the user votes for multiple candidates.

```sql
-- Check how many votes user 2 cast
SELECT COUNT(*) FROM votes WHERE user_id = 2;

-- Check how many audit logs were created for user 2
SELECT COUNT(*) FROM vote_audit_logs WHERE user_id = 2;
```

✅ **Expected:** 
- `votes` count: **2** (President + VP)
- `vote_audit_logs` count: **1** (The complete ballot)

This confirms the "Check-then-Insert" logic in the trigger works to prevent log bloat.

---

## Test 4: Application Independence (Direct SQL Bypass)

This confirms that the audit log is enforced by the database engine, even if bypassing the Laravel application or the Stored Procedure.

```sql
-- Manually insert a vote for user_id = 3 (who hasn't voted yet)
INSERT INTO votes (user_id, election_id, position_id, candidate_id, created_at, updated_at)
VALUES (3, 1, 1, 1, NOW(), NOW());

-- Check if the trigger still caught it
SELECT * FROM vote_audit_logs WHERE user_id = 3;
```

✅ **Expected:** 
- The audit log is created automatically despite not using the `sp_cast_ballot` procedure. 
- This proves the forensic trail is immutable and independent of the application layer.

---

## Test 5: Transaction Rollback (Data Integrity)

If a ballot submission fails halfway, no audit log should be left behind.

```sql
-- Try a failing ballot for user_id = 4 (invalid candidate ID)
CALL sp_cast_ballot(4, 1, '1:1,2:999');
```

❌ **Expected:** Procedure fails with an error.

**Verify NO log was created:**

```sql
SELECT COUNT(*) FROM vote_audit_logs WHERE user_id = 4;
```

✅ **Expected:** `COUNT = 0`. Since the transaction rolled back, the trigger's work was also reverted.

---

## Quick Reference: Logic Overview

| Feature | Trigger Mechanism | Benefit |
|---------|-------------------|---------|
| **Atomicity** | Check `log_exists` before insert | Prevents duplicate logs for one ballot |
| **Data Snapshot** | Joins `users` and `voter_profiles` | Captures voter context at time of vote |
| **Reliability** | Lives in MySQL Engine | Forensic log persists even if App code changes |
| **Forensics** | Captures `student_id` & `section` | Enables precise auditing of suspicious patterns |
