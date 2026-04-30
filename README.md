# MQS-ATT | MU'assasah Qur'anic School Attendance System

A dedicated attendance management system built for MU'assasah Qur'anic School, Damaturu, Yobe State. MQS-ATT streamlines daily attendance tracking, class management, and reporting for both administrators and teachers.

## Features

- **Real-Time Attendance Tracking** - Instant attendance marking with automatic timestamps
- **Student Management** - Add, edit, and organize students by classes
- **Teacher Management** - Manage teacher accounts and class assignments
- **Class Management** - Organize classes (Nursery, Tahfiz sections)
- **Teacher Attendance** - Teachers can log their own attendance with complaints
- **Weekly Reports** - Generate weekly attendance summaries
- **PDF Export** - Export professional attendance reports via DomPDF
- **Role-Based Access** - Separate portals for Admin and Teacher roles
- **Responsive Design** - Mobile-friendly interface using Bootstrap 5

## Tech Stack

- **Backend:** PHP 8.2+
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, Bootstrap 5, Font Awesome
- **PDF Generation:** DomPDF
- **Server:** XAMPP (Apache + MySQL)

## Requirements

- PHP >= 8.2
- MySQL >= 5.7 or MariaDB >= 10.4
- Apache Web Server
- Composer (for dependencies)

## Installation

### 1. Clone or Download the Project

Place the project in your XAMPP `htdocs` directory:
```
C:\xampp\htdocs\MQS_ATT
```

### 2. Set Up the Database

1. Start Apache and MySQL from XAMPP Control Panel
2. Open phpMyAdmin at `http://localhost/phpmyadmin`
3. Create a new database named `mqs_att`
4. Import the SQL file: `mqs_att.sql`

### 3. Configure Database Connection

Edit `config/db.php` if your database credentials differ from the defaults:

```php
private $host = 'localhost';
private $db_name = 'mqs_att';
private $username = 'root';
private $password = '';
```

### 4. Install Dependencies

```bash
composer install
```

### 5. Access the Application

Open your browser and navigate to:
```
http://localhost/MQS_ATT
```

## Default Login Credentials

| Role  | Email              | Password  |
|-------|--------------------|-----------|
| Admin | admin@mqsatt.edu   | (see SQL) |
| Admin | Abk@mqsatt.edu     | (see SQL) |

> **Note:** Reset passwords after first login for security.

## Project Structure

```
MQS_ATT/
├── admin/                  # Admin portal
│   ├── dashboard.php       # Admin dashboard
│   ├── classes.php         # Class management
│   ├── students.php        # Student management
│   ├── teachers.php        # Teacher management
│   ├── manage-users.php    # User management
│   ├── assignments.php     # Teacher-class assignments
│   ├── view-attendance.php # View attendance records
│   ├── teacher-attendance.php  # Monitor teacher attendance
│   ├── reports.php         # Generate reports
│   └── weekly-reports.php  # Weekly attendance reports
├── teacher/                # Teacher portal
│   ├── login.php           # Teacher login
│   ├── dashboard.php       # Teacher dashboard
│   ├── take-attendance.php # Mark student attendance
│   ├── my-attendance.php   # View own attendance
│   ├── history.php         # Attendance history
│   └── weekly-reports.php  # Weekly reports
├── config/                 # Configuration files
│   ├── db.php              # Database connection (PDO)
│   ├── auth.php            # Authentication logic
│   └── session.php         # Session management
├── includes/               # Reusable components
│   ├── header.php
│   ├── footer.php
│   └── sidebar.php
├── assets/                 # Static files
│   ├── css/
│   ├── js/
│   └── images/
├── vendor/                 # Composer dependencies (DomPDF, FPDF)
├── sql/                    # Additional SQL scripts
├── index.php               # Landing page
├── login.php               # Admin login page
├── logout.php              # Logout handler
└── mqs_att.sql             # Database schema and seed data
```

## Database Schema

### Tables

| Table              | Description                          |
|--------------------|--------------------------------------|
| `users`            | Admin and teacher accounts           |
| `students`         | Student records with class info      |
| `classes`          | Class definitions (Nursery, Tahfiz)  |
| `attendance`       | Daily attendance sessions            |
| `attendance_records` | Individual student attendance      |
| `teacher_attendance` | Teacher daily attendance + complaints |
| `teacher_class`    | Teacher-to-class assignments         |

## Usage

### Admin Portal

1. Navigate to `http://localhost/MQS_ATT/login.php`
2. Login with admin credentials
3. Manage students, teachers, classes, and assignments
4. View attendance records and generate reports
5. Monitor teacher attendance and review complaints

### Teacher Portal

1. Navigate to `http://localhost/MQS_ATT/teacher/login.php`
2. Login with teacher credentials
3. Take daily attendance for assigned classes
4. Log personal attendance with optional complaints
5. View attendance history and weekly reports

## Security

- Passwords hashed using `password_hash()` (bcrypt)
- PDO prepared statements to prevent SQL injection
- Session-based authentication with timeout
- Role-based access control (Admin/Teacher)
- XSS protection via `htmlspecialchars()`

## License

Copyright 2026 MQS-ATT. All rights reserved.  
Powered by **Buniox Tech Solutions**

---

**MU'assasah Qur'anic School, Damaturu, Yobe State**
