
# 🏥 Organ Transplant Management System

A full-stack web application designed to streamline the donor-recipient matching process. The system captures medical data through a web interface, stores it in a relational database, and runs a backend algorithm to find compatible matches based on blood type and organ requirements.

## For Demo 
http://localhost/OrganTransplant_Combined/frontend/offline_prototype.html

---

## 🏗️ System Architecture

The project follows a classic **Client-Server** architecture:

* **Frontend**: A web-based interface (HTML/JavaScript) located in the `frontend/` directory. It uses `fetch` or AJAX to communicate with the PHP API.
* **Backend**: A REST-like API built with PHP that handles data persistence and business logic.
* **Database**: A MySQL database for storing donor, recipient, and matching records.



---

## 🛠️ Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, JavaScript (ES6+) |
| **Backend** | PHP 7.4+ |
| **Database** | MySQL |
| **Communication** | JSON / HTTP POST & GET |

---

## 📁 Project Structure

```text
├── backend/
│   ├── db.php              # Database connection configuration
│   ├── add_donor.php       # Creates new donor records
│   ├── add_recipient.php   # Creates new patient records
│   ├── match.php           # Logic for blood/organ compatibility matching
│   ├── dashboard.php       # Statistics for the UI dashboard
│   ├── get_matches.php     # Fetches successful pairs for display
│   └── clear_matched.php   # Data maintenance utility
└── frontend/
    └── offline_prototype.html # The main User Interface
```

---

## ⚙️ Core Logic: The Matching Process

The system automates the matching process through `match.php`. It performs the following steps:
1.  **Selection**: It identifies donors with a status of **'Available'**.
2.  **Comparison**: It joins the `donors` and `recipients` tables where the `blood_group` matches and the `organ` matches the `required_organ`.
3.  **Assignment**: It populates the `matchtable` with these pairs.
4.  **Status Update**: It updates the donor to **'Donated'** and the recipient to **'Matched'** to prevent double-matching.

---

## 🚀 Installation & Setup

1.  **Clone the Repository**:
    Place the project folder in your local server root (e.g., `C:/xampp/htdocs/transplant_system`).

2.  **Database Configuration**:
    * Open **PHPMyAdmin**.
    * Create a database named `transplant_system`.
    * Run the SQL scripts provided in the backend files to create the `donors`, `recipients`, and `matchtable` tables.

3.  **Update Connection**:
    Ensure the credentials in `backend/db.php` match your MySQL settings (default is usually user: `root` with no password).

4.  **Access the App**:
    Navigate to `http://localhost/transplant_system/frontend/offline_prototype.html` in your browser.

---

## 🛑 Security Considerations
* **Input Handling**: Currently, the system takes direct input from `$_POST`. For a production release, implement **PDO** or **MySQLi Prepared Statements** to defend against SQL Injection.
* **Error Handling**: The `db.php` file uses `die()` for connection errors. In a live environment, these should be logged privately rather than displayed to the user.
