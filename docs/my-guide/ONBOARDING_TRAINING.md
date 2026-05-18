# 🎓 Team Training & Onboarding (2-Week Crunch Edition)

With only 14 days left, we don't have time for a full Vue.js course. We will use a **"Task-Based Learning"** approach. Your goal is to get them productive by Day 3.

---

## 1. The "Vue/Inertia" Cheat Sheet for Beginners
Teach them only these 3 concepts. If they know these, they can build 80% of the UI:
1.  **`<Link href="...">`**: This is how you change pages without a reload.
2.  **`useForm`**: This is how we send data (like adding a candidate) from the page to the Controller.
3.  **`props`**: This is how the data from the Controller (like the list of Candidates) shows up on the Vue page.

---

## 2. The Onboarding Sessions (Emergency Schedule)
*   **Session 1 (Day 1): The Setup & Demo.** Run `php artisan migrate --seed` on every laptop. Show them the registration flow.
*   **Session 2 (Day 2): The Git Flow.** Walk through **GitHub Desktop**. Make everyone do one small "Commit & Push" (e.g., adding their name to a `TEAM.md` file).
*   **Session 3 (Day 3): The CRUD Flow.** Show them one working Controller and its matching Vue page. "Look, I add a name here, it goes to this Controller, it saves to the DB, and it shows back up here."

---

## 3. Delegation Strategy (Crunch Time)
*   **Member A & B (The Frontend/UI Squad):** They take the existing Vue components and duplicate them for other modules. (e.g., take the "Announcements" UI and modify it for "Positions").
*   **Member C & D (The Data/Backend Squad):** They work on Seeders, Factories, and the basic `store()` and `destroy()` methods in Controllers.
*   **Lead (You):** You handle the "Advanced" logic: Stored Procedures, Triggers, and the "Vote Casting" complex Vue component.

---

## 4. How to Mentor in a "War Room"
*   **Screen Sharing:** If someone is stuck for 15 minutes, jump on a Discord call and share screens. Don't let them sit in silence.
*   **The "Copy-Paste-Modify" Rule:** Tell them: "Don't write Vue from scratch. Find a page that works, copy it, and change the labels." This is how juniors learn fastest.

---

## 5. Daily Check-in (10 Minutes)
Every night at 8:00 PM (or whenever you meet):
1.  "What did you finish today?"
2.  "What are you doing tomorrow?"
3.  "Are you stuck on anything?" (If yes, resolve it immediately).
