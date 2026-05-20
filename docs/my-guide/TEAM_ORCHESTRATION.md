# ⚔️ The "War Room" Orchestration Guide: 14 Days to Defense

As the Lead, you have built the **Engine** (Stored Procs & Triggers). Now you must manage the **Factory** (The Team). With only 14 days left, we will divide the team into 3 specialized squads.

---

## 👥 Team Structure: The Squad System

### **Squad 1: The UI/UX Squad (2 Members)**
*   **Skill Level:** Beginners (HTML/CSS focus).
*   **Their World:** `resources/js/Pages/`
*   **Mission:** Make the app look professional and responsive.
*   **Tasks:**
    1.  **Voter Dashboard:** Add "Quick Stats" cards (Total Candidates, Election Deadline).
    2.  **Admin Panel UI:** Refine the tables for Candidates and Positions.
    3.  **About/Contact Pages:** Fill in real content and school branding.

### **Squad 2: The CRUD/Admin Squad (2 Members)**
*   **Skill Level:** Intermediate (Laravel Controllers/Models focus).
*   **Their World:** `app/Http/Controllers/` + `routes/web.php`
*   **Mission:** Build the management tools for the Admin.
*   **Tasks:**
    1.  **Announcements Module:** Create the "Create/Edit/Delete" functionality.
    2.  **Position Management:** Allow admins to add new positions (e.g., "Auditor").
    3.  **Voter List:** Build a table showing all registered voters and their status.

### **Squad 3: The Architecture Lead (YOU)**
*   **Mission:** Protect the database and handle "High-Stakes" features.
*   **Tasks:**
    1.  **Analytics:** Build the Stored Procedures or Views for the "Real-time Results" charts.
    2.  **Quality Control:** Review every single Pull Request before it merges to `develop`.
    3.  **The "Glue":** Ensure Squad 2’s data correctly feeds into Squad 1’s UI.

---

## 📅 The 14-Day Sprint Schedule

### **Days 1-3: The Setup & First Sprint**
*   **The Meeting:** Hand out these assignments. Walk them through the **GitHub Desktop** flow.
*   **Goal:** Every member must make **one successful commit** by Day 2.

### **Days 4-7: Feature Rush**
*   Squad 1 & 2 work in parallel. 
*   **Lead's Role:** Spend 1 hour every night on Discord reviewing their code. If they are stuck, fix it with them via screen share.

### **Days 8-11: The "Advanced" Polish**
*   You implement the **Results Charts** using the data from your database views.
*   The team starts "Bug Hunting"—clicking every button to see if it breaks.

### **Days 12-14: Defense Rehearsal**
*   **Documentation:** Everyone writes one section of the `Master Plan`.
*   **Speaking:** Member C practices explaining the Stored Procedure (you coach them!).
*   **Demo:** Practice the "Live Demo" on the Lead's machine.

---

## 🛠️ Orchestration Tools (The Leader's Toolbelt)

1.  **The Task Board (GitHub Issues or WhatsApp):**
    *   Never say "Work on the Admin panel."
    *   Say: "Member A: Add a 'Delete' button to the Announcements table. Due: Tomorrow 8 PM."
    *   **Specific, Measurable, Time-bound.**

2.  **The "15-Minute Rule":**
    *   Tell them: "If you are stuck for 15 minutes, post a screenshot in the group chat. Do not sit in silence."

3.  **The "Sanity Check" Seeder:**
    *   If a teammate says "My app is broken," your first instruction is: `php artisan migrate:fresh --seed`. If it's still broken, then you investigate.

---

## 💡 Lead’s Tip: How to keep Authority
Don't be the "Mean Boss," be the **"Lead Architect."** 
If they write messy code, say: *"This works, but for an Advanced Database class, we should use a database constraint here to make it more secure. Let me show you how."*
