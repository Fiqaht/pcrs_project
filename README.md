# PCRS — Polytechnic Course Registration System

A full-stack web application built with **PHP**, **MySQL**, **Bootstrap 5**, and **AJAX** for managing course registration in a polytechnic environment.

## Features

- **User Authentication** — Register, login, logout with bcrypt password hashing
- **Role-Based Access** — Admin and Student roles with different permissions
- **Course Management (Admin)** — Add, edit, delete courses with modal forms
- **Course Registration (Student)** — Browse and enroll in available courses
- **My Courses (Student)** — View and drop enrolled courses dynamically
- **AJAX Live Search** — Search courses without page refresh
- **AJAX Dynamic Load** — My Courses page loads and updates without reload
- **Form Validation** — Both client-side (JavaScript) and server-side (PHP)
- **Prepared Statements** — All database queries use PDO prepared statements

## Tech Stack

| Layer     | Technology              |
|-----------|-------------------------|
| Frontend  | Bootstrap 5, Vanilla JS |
| Backend   | PHP 8+                  |
| Database  | MySQL (PDO)             |
| Server    | Laragon / XAMPP / WAMP  |

## Project Structure

```
pcrs_project/
├── config/
│   ├── db.php          # Database connection (PDO)
│   └── setup.sql       # Database schema + seed data
├── includes/
│   ├── auth.php        # Session protection functions
│   ├── header.php      # Navbar + sidebar layout
│   └── footer.php      # Footer + JS imports
├── css/
│   └── style.css       # Custom dark theme stylesheet
├── js/
│   ├── app.js          # Sidebar toggle, alerts, confirm delete
│   └── ajax_search.js  # Live course search (AJAX)
├── login.php           # Login page
├── register_user.php   # Student registration page
├── index.php           # Dashboard
├── manage_courses.php  # Admin: Add / Edit / Delete courses
├── register_course.php # Student: Browse & enroll in courses
├── my_courses.php      # Student: View & drop enrolled courses
├── load_my_courses.php # AJAX endpoint: return enrolled courses HTML
├── drop_logic.php      # AJAX endpoint: handle course drop
├── search_courses.php  # AJAX endpoint: return course search results JSON
└── logout.php          # Destroy session and redirect
```

## Setup Instructions

### 1. Clone the repository
```bash
git clone https://github.com/yourusername/pcrs_project.git
```

### 2. Move to your local server folder
```
C:\laragon\www\pcrs_project\
```

### 3. Create the database
Open HeidiSQL or phpMyAdmin and run:
```
config/setup.sql
```

### 4. Configure database connection
Edit `config/db.php` with your credentials:
```php
$host = "localhost";
$db   = "pcrs_db";
$user = "root";
$pass = "";
```

### 5. Run the application
Open your browser and go to:
```
http://localhost/pcrs_project/login.php
```

## Default Admin Account

| Field    | Value       |
|----------|-------------|
| Username | admin       |
| Password | Admin@1234  |

> ⚠️ Change the admin password after first login!

## Assessment Info

- **Course:** DFP40443 Full Stack Web Development
- **Assessment:** Mini Proje    ct 2
- **Institution:** Politeknik Sultan Idris Shah
