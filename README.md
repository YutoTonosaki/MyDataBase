# PHP MySQL Database Project (SaeedDB & CompanyDB)

A dynamic web application showcasing relational database integration, schema design, and CRUD (Create, Read, Update, Delete) operations using **PHP** and **MySQL (PDO)**.

This repository features two distinct database management systems running side by side:
1. **SaeedDB (Student Database)**: A baseline system for managing student profiles.
2. **CompanyDB (Company Database)**: An extended relational system managing departments, employees, and department managers.

---

## Features

### 1. Student Database (SaeedDB)
- Establish connection to the local MySQL server.
- Initialize database and the `Student` table structure.
- Register new students, update student details, remove records, and retrieve query matches.

### 2. Company Database (CompanyDB)
- **Custom Schema Design**: Implements a robust relational database with structural constraints, primary keys, and foreign keys.
- **Department Management**: Add and manage organizational departments (`DNumber`, `DName`).
- **Employee Management**: Register employees (`SSN`, `FName`, `Minit`, `LName`, `BDate`, `Address`, `Salary`, `Bonus`, `Email`, `Gender`, `DNumber`) with checks for optional fields and numeric constraints.
- **Dynamic Updates**: Modifies employee records (Salary, Bonus, Department) using dynamic SQL query construction to update only specified fields.
- **Relational Queries**: Employs SQL `LEFT JOIN` operations to fetch and render complete employee profiles, seamlessly linking employee records with their respective department names.

---

## Authorship & Credits

To ensure academic integrity, the authorship of the codebase is structured as follows:

* **Baseline Templates**: The original front-end layouts and standard PHP/PDO connectivity code templates were created by instructor **Saeed Mirjalili** as part of the **CPSC 2221** course curriculum at Langara College.
* **Custom Schema & Subsystem Expansion**: The relational schema design for `CompanyDB` and the full end-to-end implementation of the CompanyDB system (including HTML views, dynamic SQL update scripts, relational join queries, and optional parameter handling) were designed and developed by **Yuto Tonosaki**.

---

## Getting Started (Local Setup)

To run this application locally on your machine, follow these instructions:

### Prerequisites
- Install **XAMPP** (or MAMP / WampServer) to run Apache and MySQL.

### Setup Instructions
1. **Clone/Copy the Project**:
   Place the project folder inside XAMPP's document root directory:
   `/Applications/XAMPP/xamppfiles/htdocs/saeedDB/`

2. **Start the Servers**:
   Open XAMPP Control Panel and start both **Apache Web Server** and **MySQL Database**.

3. **Access the Site**:
   Open your browser and navigate to:
   ```text
   http://localhost/saeedDB/
   ```

4. **Initialize Databases**:
   - Use the **SaeedDB** section to initialize the student database and table.
   - Go to the **CompanyDB** section to connect, create the `CompanyDB` database, and construct the relational tables before inserting test records.
