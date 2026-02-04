# Placement Management System (PMS)

A simple, role-based placement management portal built with PHP, MySQL, and Vanilla JS.

## Tech Stack

- **Frontend**: HTML5, CSS3, JavaScript (Fetch API)
- **Backend**: PHP 8+ (MVC Structure)
- **Database**: MySQL

## Installation

1.  Copy this folder to `C:\xampp\htdocs\pms-website`.
2.  Import `sql/pms_schema.sql` into your MySQL database `pms_db`.
3.  Configure `backend/config/database.php` if you have a database password.
4.  Open `http://localhost/pms-website/frontend/index.html`.

## Default Credentials

- **Super Admin**: `superadmin@pms.com` / `password`
- **Student**: Register via the registration page.
- **Admin**: You can manually insert an admin into `users` table or update a registered user's role to `admin`.

## API Structure

- `/backend/api/auth`: Login, Register
- `/backend/api/admin`: Company, Job, Student management
- `/backend/api/student`: Profile, Job Application
