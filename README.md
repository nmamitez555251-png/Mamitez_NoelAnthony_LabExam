# Login and Registration System

A simple PHP and MySQL authentication project with a blue-to-purple gradient design inspired by the provided reference image.

## Features
- Login using email address or phone number
- User registration
- Required-field and input validation
- Email and phone format validation
- Password length and letter/number checks
- Password confirmation
- Password hashing using PHP `password_hash()`
- Prepared SQL statements
- Session-based login and logout
- Login and registration navigation

## Requirements
- PHP 7.4+ (PHP 8+ recommended)
- MySQL or MariaDB
- XAMPP, WAMP, or another local PHP server

## Setup using XAMPP
1. Copy the project folder into `htdocs`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin`.
4. Import `database/database.sql`.
5. If your MySQL username or password is different, update `config.php`.
6. Open `http://localhost/Mamitez_NoelAnthony_LabExam/` in your browser.

## Test the system
1. Select **Signup now** from the login page.
2. Register with a valid name, email, phone number, and password.
3. Return to the login page and log in using either the email or phone number.
4. Try submitting empty fields or mismatched passwords to see validation messages.
5. Use **Log Out** to end the session.


## Figma Design
View the Login and Registration System UI/UX Design:
[Figma Design Link](https://www.figma.com/design/aASFDhKNn2JCDhIUBDon96/Mamitez_NoelAnthony_Login_Registration?node-id=0-1&t=4vVgX14dHENWfY6r-1)


# Screen Recording
[Watch Screen Recording on Google Drive](https://drive.google.com/file/d/1KCNTls_xDgELBnkNUxic5zKb4-Vfxe4W/view?usp=sharing)

