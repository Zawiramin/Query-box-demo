# 🧠 Query Box Demo (PHP + MySQL)

> 💡 A self-initiated backend prototype inspired by a real client KPI Dashboard issue — simulating a secure, interactive SQL Query Box feature using PHP, MySQL, and XAMPP.

---

## 📍 Background

During development of a **KPI Dashboard** for a client, the backend *query box* feature failed to function during UAT due to server-side limitations.  

Rather than waiting for resolution, I took the initiative to **rebuild the feature locally** using PHP and MySQL to understand how a secure “live query interface” could be implemented.

This project reproduces the **core functionality of that dashboard module**, allowing users to run SQL queries (restricted to `SELECT` statements for security), view query results, and manage saved reports.

It demonstrates my **problem-solving initiative**, **secure backend design thinking**, and **hands-on ability** to prototype database-driven features quickly.

---

## ⚙️ Tech Stack

| Component | Description |
|------------|-------------|
| **Frontend** | HTML, CSS (inline styling & Bootstrap-like layout) |
| **Backend** | PHP (XAMPP local server) |
| **Database** | MySQL |
| **Tools** | XAMPP, phpMyAdmin, VS Code, GitHub |

---

## Features Overview

### 1. Query Execution
- Users can input **custom SQL queries**.
- Only `SELECT` queries are allowed — enforced via regex validation in `query.php`.
- Returns JSON results that are rendered dynamically on the page.

### 2. Query Feedback
- Displays **clear feedback messages**:
  - ✅ `[OK]` for successful queries
  - ❌ `[ERROR]` for invalid or restricted queries
- Shows column names dynamically after each run.

### 3. Report Saving
- Allows saving of executed queries along with **custom column labels**.
- Stores data in:
  - `saved_reports` (report metadata)
  - `saved_report_columns` (custom labels per column)
- Uses **transactional inserts** for data integrity.

### 4. Report Listing & Deletion
- Lists all saved reports with ID, name, and timestamp.
- Enables deletion of specific reports through `delete_report.php`.
- Uses prepared statements to ensure safe SQL operations.

### 5. Security & Design
- Query validation restricts execution to **SELECT-only** statements.
- No inline query execution — all logic flows through server-side PHP.
- Errors are logged internally (`ini_set('log_errors', 1)`) but not exposed to users.
- Uses **prepared statements** and **transactions** to prevent SQL injection.

---

## 🧰 Folder Structure

query-box-demo/

┣ index.html # Frontend UI – main interface for running and saving queries

┣ config.php # Database credentials (loaded by all PHP scripts)

┣ query.php # Core query executor – validates and runs SELECT queries only

┣ save.php # Saves reports and column label mappings (transactional)

┣ list_reports.php # Lists all saved reports

┣ delete_report.php # Deletes report records safely



---

## 🚀 Setup Instructions (Local)

1. **Clone this repository**
   ```bash
   git clone https://github.com/zawiramin/query-box-demo.git

2. Move to XAMPP directory
example
C:\xampp\htdocs\query-box-demo

4. Create database
   
Open phpMyAdmin → create a database (e.g. querybox_db).

Create tables:

 ```
CREATE TABLE saved_reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    report_name VARCHAR(255),
    query_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  );

  CREATE TABLE saved_report_columns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT,
    column_name VARCHAR(255),
    column_label VARCHAR(255),
    FOREIGN KEY (report_id) REFERENCES saved_reports(report_id)
  );
 ```
5. Access the app
   
Visit http://localhost/query-box-demo

Try running: 
SELECT * FROM fact_sales;


## 🧠 Key Learnings

| Area	| What I Practiced |
|------------|-------------|
| Backend Design	| Built a secure PHP API layer with proper error handling |
| Database Integration	| Implemented transactions and prepared statements |
| Security Awareness	| Enforced query-type validation to prevent misuse |
| Problem Solving	| Recreated a broken production feature independently |
| UI–Backend Sync	| Designed a complete workflow from input → fetch → feedback |

> 💬 “When systems fail in production, innovation starts with local experiments.”

## 🏁 Summary

This project represents more than just PHP scripts — it’s an example of initiative, system understanding, and technical resilience.
When a production component failed during testing, I explored and built a functional local prototype that:

1. replicated the expected backend logic,
2. enforced query-level security,
3. and demonstrated end-to-end integration between user input and database interaction.

## 🧑‍💻 Author

Muhammad Zawir Amin Ahmad Farid
