# 📊 Plan: Voter Turnout Analytics Page

This document outlines the strategy for enhancing the `vw_voter_turnout` database view and implementing a dedicated **Admin Analytics Page** with filtering capabilities.

---

## 1. Database Layer: Enhanced `vw_voter_turnout`

The current view groups by `course` and `year_level`. To support more granular filtering, we will update it to include `section`.

### Updated SQL Logic:
```sql
CREATE OR REPLACE VIEW vw_voter_turnout AS
SELECT 
    e.id AS election_id,
    e.title AS election_title,
    vp_all.course AS program,
    vp_all.year_level,
    vp_all.section,
    COUNT(DISTINCT vp_all.user_id) AS total_eligible,
    COUNT(DISTINCT v.user_id) AS total_voted,
    ROUND(
        IF(COUNT(DISTINCT vp_all.user_id) > 0, 
           (COUNT(DISTINCT v.user_id) / COUNT(DISTINCT vp_all.user_id)) * 100, 
           0), 
        2
    ) AS turnout_percentage
FROM 
    elections e
CROSS JOIN 
    voter_profiles vp_all
LEFT JOIN 
    votes v ON v.election_id = e.id AND v.user_id = vp_all.user_id
GROUP BY 
    e.id, e.title, vp_all.course, vp_all.year_level, vp_all.section;
```

---

## 2. Backend Layer: `AnalyticsController`

A new controller will handle the data retrieval for the analytics page.

- **Route:** `GET /admin/analytics`
- **Logic:**
    - Fetch all elections for the dropdown.
    - Fetch unique programs (courses), year levels, and sections for the filters.
    - Query `vw_voter_turnout` with optional filters.
    - Return data to Inertia.

---

## 3. Frontend Layer: `admin/Analytics.vue`

A dedicated page for visualizing voter participation.

### Key Features:
1.  **Dedicated Page:** A new route and view strictly for analytics.
2.  **Filter Bar:**
    - **Election Select:** Choose which election to analyze.
    - **Program Select:** Filter by Course (e.g., BSIT, BSIS).
    - **Year Level Select:** Filter by 1st, 2nd, 3rd, 4th Year.
    - **Section Select:** Filter by specific section.
3.  **Summary Cards:**
    - Total Eligible Voters (for selected filters).
    - Total Votes Cast.
    - Overall Participation Rate (Large % display).
4.  **Visualizations (Chart.js):**
    - **Turnout Bar Chart:** Similar styling to the Dashboard, comparing turnout across filtered groups.
    - **Participation Progress Bar:** Color-coded based on percentage.
5.  **Auto-Refresh:** The page will automatically poll for fresh data every **1 minute** to provide real-time updates during election day.

---

## 4. Implementation Steps

1.  **Migration:** Create a migration to update the `vw_voter_turnout` view.
2.  **Controller:** Create `app/Http/Controllers/AnalyticsController.php`.
3.  **Route:** Register the route in `routes/web.php` under the admin middleware group.
4.  **UI Component:** Create `resources/js/pages/admin/Analytics.vue`.
5.  **Navigation:** Add "Analytics" link to the admin sidebar/navigation.
