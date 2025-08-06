# PHP Login System

A simple, procedural PHP-based user authentication system with registration, login, and logout functionality. It uses a MySQL database and demonstrates basic security practices like password hashing and prepared statements to prevent SQL injection.

## Features

-   User Registration
-   User Login & Logout
-   Session Management
-   Password Hashing with `password_hash()`
-   MySQLi with Prepared Statements
-   Simple Admin User Creation Script

## File Structure

```
/
├── include/
│   ├── connection.php  # Database connection settings
│   └── function.php    # Handles login and registration logic
├── add_admin.php       # Script to create a default admin user
├── index.php           # Login page
├── logout.php          # Terminates the user session
├── register.php        # Registration page
├── style.css           # CSS for styling the forms
├── users.sql           # SQL schema for the users table
└── welcome.php         # Page displayed after successful login
```

## Prerequisites

-   A web server environment like XAMPP, WAMP, or MAMP.
-   PHP 7.x or higher.
-   MySQL or MariaDB.

## Setup and Installation

1.  **Place Files**: Copy the project files into your web server's root directory (e.g., `htdocs` for XAMPP).

2.  **Create Database**:
    -   Open a database management tool like phpMyAdmin.
    -   Create a new database named `demologin`.
    -   Select the `demologin` database and import the [`users.sql`](users.sql) file to create the `users` table structure.

3.  **Database Connection**:
    -   Open [`include/connection.php`](include/connection.php).
    -   Verify that the database credentials (`$db_host`, `$db_user`, `$db_pass`, `$db_name`) match your local environment. The defaults are set for a standard XAMPP installation.

4.  **Create Admin User**:
    -   Open your web browser and navigate to `http://localhost/demologin/add_admin.php`.
    -   This script will create a default admin user with the following credentials:
        -   **Username**: `admin`
        -   **Password**: `admin`

5.  **Run the Application**:
    -   Navigate to `http://localhost/demologin/` to access the login page.

## Usage

-   **Register**: Go to the "Sign Up" page from the login screen to create a new user account.
-   **Login**: Use the credentials of an existing user (like the default admin) on the "Sign In" page.
-   **Logout**: After logging in, you will be redirected to the welcome page. Click the "Logout" link to end your session and return to the login page.