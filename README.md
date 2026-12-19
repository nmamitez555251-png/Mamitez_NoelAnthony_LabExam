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
6. Open `http://localhost/Lastname_Firstname_LabExam/` in your browser.

## Test the system
1. Select **Signup now** from the login page.
2. Register with a valid name, email, phone number, and password.
3. Return to the login page and log in using either the email or phone number.
4. Try submitting empty fields or mismatched passwords to see validation messages.
5. Use **Log Out** to end the session.

## Before submission
- Rename the folder and repository using your actual surname and first name.
- Add your public Figma link here once available, if required by your instructor.
- Put your short screen recording inside the `recording/` folder.
- Do not upload database passwords or other private credentials.
