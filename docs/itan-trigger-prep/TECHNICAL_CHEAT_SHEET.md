# 🎓 Technical Cheat Sheet (Triggers & Forensic Security)

Use these advanced terms during your defense to prove deep technical understanding.

### 1. Application-Level Independence
*   **Definition:** The logging logic lives in the Database Engine (MySQL), not the Application Code (PHP).
*   **Why it matters:** Even if the website is hacked or the code is broken, the database will **forcefully** record what happens.

### 2. Forensic Snapshotting
*   **Definition:** Capturing a full copy of a record's attributes (like Course/Year) at the exact moment an event occurs.
*   **Why it matters:** It prevents "Retroactive Tampering." If a student changes their course *after* voting, the Audit Log still shows what their course was at the moment they cast the ballot.

### 3. Context-Aware Triggers
*   **Definition:** Triggers that "know" who the performer is by reading session variables (`@auth_user_id`).
*   **Why it matters:** It provides **Performer Attribution**. We can differentiate between a "Self-Update" and an "Admin Overwrite."

### 4. Transactional Integrity
*   **Definition:** Ensuring that logs are written in the same transaction as the data change.
*   **Why it matters:** It guarantees that you can never have a "ghost change" (a change without a log) or a "ghost log" (a log without a change). It's all-or-nothing.

### 5. Intelligent Multi-Table Fallback
*   **Definition:** Logic that searches multiple profile tables (`voter_profiles` vs `candidates`) to find demographic data.
*   **Why it matters:** It handles complex user roles. A user might be a "Voter" one day and a "Candidate" the next; our forensic engine finds them regardless of which table they live in.

### 6. Integer-Based Demographic Standard
*   **Definition:** Storing year levels as numbers (`1, 2, 3`) and formatting them in the UI.
*   **Why it matters:** It ensures data sorting and filtering are high-performance and avoids string-comparison errors in the database triggers.

---
*Prepared by Gemini CLI for Itan’s Final Presentation.*
