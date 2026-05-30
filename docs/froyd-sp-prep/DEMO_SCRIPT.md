# 🎙️ Stored Procedure Script (Simple & High-Scoring)

> **Goal:** Explain the hard work we did in the database using clear, simple words that prove we know our stuff.

---

## 🎬 Part 1: Voting Engine (`sp_cast_ballot`)

### **What to do:**
1.  Open the **Voter Dashboard**.
2.  Pick your candidates.
3.  Have **phpMyAdmin** open in another tab with the code visible.

### **What to say:**
"For my part, I'll demo how we made the voting process super safe. Most websites just save one vote at a time using simple code. But for this project, we built a **Stored Procedure** called `sp_cast_ballot`. This means the logic lives inside the database itself."

**(Click 'Submit Vote' and switch to phpMyAdmin)**

"Inside this code, we made it do three important things:
1.  **The Double-Click Protector:** We used `FOR UPDATE` to lock the voter's row. If a student tries to click 'Submit' twice really fast, the database makes the second click wait. This physically stops double-voting.
2.  **The All-or-Nothing Rule:** We wrapped everything in a **Transaction**. If the internet cuts out while saving the 5 votes, the database will undo everything so it doesnt end up with a half-finished ballot. It's either 100% saved or 0%.
3.  **The Loop:** The database actually 'unpacks' the ballot string and saves each vote one by one in a fast loop, which is much more efficient than the old way."

---

## 🎬 Part 2: Election Archiving (`sp_archive_election`)

### **What to do:**
1.  Open the **Admin Election page**.
2.  Find an ended election and click the amber **Archive** button.

### **What to say:**
"we also built the **Archiving System**. Databases can get slow if they have years of old votes sitting in the main tables. To fix this, we created a stored procedure that moves old data to a separate 'History' table."

"Also, we didn't just delete old data. We used this command to 'bulk move' everything to a separate table. It’s like moving old files into archive storage so our main table stays clean and fast for the next election."

**(Click the Archive button and show the `votes_history` table)**

"When I click this, the database instantly moves thousands of rows into our votes_history table. This keeps our main system fast and clean. It’s a one-way move also to ensures our history is safe and doesn't slow down the live voting."

---

