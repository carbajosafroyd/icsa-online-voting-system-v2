# 🕵️ Simple Visual Guide & Q&A

Use this guide to show the instructor exactly where the "Advanced" work is, without using confusing jargon.

---

## 🖼️ Visual 1: Showing the Double-Vote Protection
**Focal Point:** Point your mouse at `FOR UPDATE` in the code.

**What to say:**
"Here is where we stop double-voting. This line tells the database to 'lock' the voter's account for a split second while they are voting. If they click the button twice, the database sees this lock and makes the second request wait until the first one is finished. This is way safer than just checking it in the website code."

---

## 🖼️ Visual 2: Showing the All-or-Nothing Rule
**Focal Point:** Point at `START TRANSACTION` and `ROLLBACK`.

**What to say:**
"We made sure the database follows the 'All-or-Nothing' rule. If anything goes wrong—like the power going out or a database error—this `ROLLBACK` command tells the database to undo every vote in that ballot. This makes sure no one ends up with a broken or half-saved vote."

---

## 🖼️ Visual 3: Showing the Archiving Move
**Focal Point:** Point at `INSERT INTO votes_history ... SELECT`.

**What to say:**
"For our history system, we didn't just delete old data. We used this command to 'bulk move' everything to a separate table. It’s like moving old files into archive storage so our main table stays clean and fast for the next election."

---

## 🙋 Likely Questions & Simple Answers

**Q: Why use a Stored Procedure?**
*   **Simple Answer:** "It keeps our rules inside the database. That way, no matter how someone tries to save data, the database always follows our security checks. It's also much faster."

**Q: Why not just use normal PHP code?**
*   **Simple Answer:** "Website code can be slow and sometimes lets two people do the same thing at once (race conditions). By doing it in SQL, the database engine handles everything safely in one go."

**Q: What is the history table for?**
*   **Simple Answer:** "It's for 'Data Warehousing'. It lets us keep old records for years without making our current live voting slow."
