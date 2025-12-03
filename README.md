# 🎓 Student Feedback and Evaluation System (SFES)

A comprehensive web application designed to manage and analyze student feedback and evaluations for courses and instructors. This system is a vital tool for academic quality assurance and continuous improvement.

## ✨ Key Features

* **Secure & Anonymous Submission:** Students can submit feedback securely, with an option for anonymous or authenticated submission to ensure honest input.
* **Intuistic Admin Dashboard:** A dedicated interface for administrators to efficiently review, filter, and manage all submitted comments and evaluations.
* **Dynamic Reporting and Analysis:** Generates detailed, customizable reports based on courses, instructors, or time periods, allowing administrators to pinpoint areas for improvement.
* **Comment Management:** Advanced tools for administrators to categorize and track comments (e.g., *Requires Follow-up*, *Resolved*, etc.).
* **Responsive Design:** Optimized user interfaces (UI) and user experience (UX) that function seamlessly across desktop and mobile devices.

## 🛠️ Technology Stack

This is a full-stack web application developed using the following technologies:

| Category | Technology | Purpose |
| :--- | :--- | :--- |
| **Backend** | **PHP** | Handling business logic, server-side validation, and database interactions. |
| **Database** | **MySQL/MariaDB** | Persistent storage for all evaluation data, user accounts, and system settings. |
| **Frontend** | **HTML5 & CSS3** | Structure and styling of the user interface. |

## 🚀 Local Setup Guide

Follow these steps to get a copy of the project up and running on your local machine.

### Prerequisites

Ensure you have the following installed:
* **Local Server Environment:** **XAMPP** or **WAMP** (to run PHP and MySQL).
* **Git:** For version control.

### Installation Steps

1.  **Clone the Repository:**
    Open your terminal/command prompt and run the following command to download the project:
    ```bash
    git clone [https://github.com/salmasaied2/Student_feedback_system.git](https://github.com/salmasaied2/Student_feedback_system.git)
    ```
2.  **Move Files:**
    Place the project folder inside your local server's web root directory (e.g., `C:\xampp\htdocs\`).
3.  **Database Setup:**
    * Start the Apache and MySQL services in your local server control panel (e.g., XAMPP Control Panel).
    * Navigate to `http://localhost/phpmyadmin/`.
    * Create a new database with the name specified in your PHP connection files.
    * Import the `DataBase.sql` file (if included in your project) into the newly created database.
4.  **Configuration:**
    * Locate the database connection file (e.g., `db_config.php`).
    * Update the database credentials (username, password, database name) to match your local setup (default is usually user `root` with no password).
5.  **Run the System:**
    Open your web browser and access the application via:
    ```
    http://localhost/student_feedback_system
    ```

## 🤝 Contribution

Contributions are welcome! If you have suggestions for improvement or encounter any issues, please feel free to open a detailed [Issue].

## 📄 License

This project is licensed under the [MIT License]. (You can adjust the license name here if you choose a different one).
