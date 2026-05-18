# 🗺️ Master Project Roadmap & Architectural Overview

## Project Mission
To transform the **ICSA Online Voting System** from a standard web application into a **Professional Advanced Database System** that demonstrates excellence in database engineering, concurrency management, and data integrity.

---

## 📑 Table of Contents

1.  **[Database Architecture & Design](./DB_ARCHITECTURE.md)**
    *   ERD, Normalization, Indexing Strategy, and Constraints.
2.  **[Advanced Database Programming](./DB_PROGRAMMING.md)**
    *   Stored Procedures, Triggers, Views, and Transactions.
3.  **[Collaboration & Workflow](./COLLABORATION_WORKFLOW.md)**
    *   Git Strategy, Migration-based DB Sync, and Team Standards.
4.  **[Business Intelligence & Analytics](./BI_ANALYTICS.md)**
    *   Data Warehousing, Reporting Views, and Performance Tuning.
5.  **[Security & Reliability](./SECURITY_RELIABILITY.md)**
    *   Race Condition Mitigation, SQL Injection, and Audit Logging.

---

## 📅 High-Level Roadmap

### **Phase 1: The Foundation (Weeks 1-2)**
*   **Goal:** Establish the schema and collaboration workflow.
*   **Key Tasks:** Refine ERD, implement Foreign Key constraints, and setup GitHub branch protection.
*   **Tech focus:** Indexing and Normalization.

### **Phase 2: The Logic (Weeks 3-4)**
*   **Goal:** Move business logic into the database layer.
*   **Key Tasks:** Write the `sp_cast_ballot` procedure and `trg_audit_votes` trigger.
*   **Tech focus:** Stored Procedures and Transaction Management.

### **Phase 3: The Integration (Weeks 5-6)**
*   **Goal:** Connect the Laravel Backend to the Advanced DB Logic.
*   **Key Tasks:** Refactor controllers to use DB statements, implement global error handlers for DB exceptions.
*   **Tech focus:** Concurrency Control (Row-level locking).

### **Phase 4: The Presentation (Weeks 7-8)**
*   **Goal:** Build the UI and Analytics Dashboard.
*   **Key Tasks:** Create the voting interface, generate real-time charts from DB Views.
*   **Tech focus:** Performance Optimization and Analytical Queries.

---

## 🎯 Defense Preparation Strategy
Every architectural decision we make will be documented with a "Technical Rationale". This allows any team member to explain **WHY** we used a Stored Procedure instead of a Laravel Eloquent model for voting, which is exactly what the instructor will ask.
