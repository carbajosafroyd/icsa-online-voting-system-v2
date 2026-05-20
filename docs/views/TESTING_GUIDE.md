# 🧪 Testing Guide: Election Results View

> **How to verify that `vw_election_results` correctly aggregates and ranks candidates.**

---

## Test 1: Verify View Existence

Open **phpMyAdmin**, select your database, and run:

```sql
-- Check if the view exists
SHOW FULL TABLES WHERE Table_type = 'VIEW' AND Starts_with(Tables_in_icsa_online_voting_system_v2, 'vw_');
```

✅ **Expected:** `vw_election_results` appears in the list.

---

## Test 2: Basic Data Retrieval

```sql
-- Select all results
SELECT * FROM vw_election_results;
```

✅ **Expected:** You see a list of all candidates across all elections, with their current `total_votes` and `current_rank`.

---

## Test 3: Real-Time Ranking Update

This test verifies that the view responds immediately to changes in the `candidates` table.

1.  **Identify a position** where there are at least 2 candidates.
2.  **Check their current rank:**
    ```sql
    SELECT candidate_name, total_votes, current_rank 
    FROM vw_election_results 
    WHERE position_name = 'President';
    ```
3.  **Manually update the votes** for the candidate in 2nd place to be higher than 1st place:
    ```sql
    -- Replace [Candidate_ID] with the ID of the 2nd place candidate
    UPDATE candidates SET votes_count = 5000 WHERE id = [Candidate_ID];
    ```
4.  **Check the view again.**

✅ **Expected:** The candidate you updated should now have `current_rank = 1`.

---

## Test 4: Tie-Breaking Logic

Verify that candidates with equal votes are sorted alphabetically by name.

1.  **Set two candidates to have the same vote count:**
    ```sql
    UPDATE candidates SET votes_count = 100 WHERE position_id = 1;
    ```
2.  **Query the standings:**
    ```sql
    SELECT candidate_name, total_votes, current_rank 
    FROM vw_election_results 
    WHERE position_id = 1 
    ORDER BY current_rank, candidate_name;
    ```

✅ **Expected:** Candidates have the same `current_rank`, but they are sorted correctly in the result set by name.

---

## Test 5: Election Filtering (Active vs. Historical)

```sql
-- View CURRENT live elections
SELECT * FROM vw_election_results WHERE election_is_active = 1;

-- View PAST historical results
SELECT * FROM vw_election_results WHERE election_is_active = 0;
```

✅ **Expected:** The results are filtered correctly based on the `is_active` flag in the `elections` table.
