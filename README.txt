# CSC 3800 – Project Part 1: ACM Registration and Login System

## Project Overview

This project involves developing a registration and login system for the Association for Computing Machinery (ACM) using HTML, PHP, JavaScript, and MySQL.

The application allows users to register an account, stores their information in a MySQL database, and verifies their credentials when logging in.

## Project Files

- `register.html` – Registration form with required fields and JavaScript validation.
- `register.php` – Processes registration information and inserts records into the database.
- `login.html` – Login form for existing users.
- `login.php` – Verifies user credentials and displays a welcome message.
- `task2_database.sql` – SQL script for creating the ACMJonathan database and required tables.
- `TESTING_GUIDE.txt` – Instructions for testing registration and login functionality.
- `README.txt` – Additional project documentation.

## Technologies Used

- HTML – Page structure and forms.
- JavaScript – Client-side form validation.
- PHP – Registration and login processing.
- MySQL – Database creation and user information storage.
- XAMPP – Local Apache and MySQL development environment.
- GitHub – Project file storage and version control.

## Setup Instructions

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the `CSC3800PP1` folder into `C:\xampp\htdocs\`.
4. Open phpMyAdmin at `http://localhost/phpmyadmin`.
5. Import `task2_database.sql`.
6. Open the login page:

   `http://localhost/CSC3800PP1/login.html`

7. Register a new account and test the login functionality.

## Registration Validation

The registration form includes the following validation requirements:

- First and last names must contain letters A–Z only.
- Email addresses must end in `@uncp.edu`.
- All required fields must be completed.
- Registration information is processed through `register.php`.

## Login Functionality

The login system:

- Accepts registered user credentials.
- Checks usernames and passwords against the database.
- Uses SHA-1 password verification as specified in the course exercise.
- Displays a welcome message after successful authentication.
- Rejects incorrect login credentials.

## Testing

The following tests are included:

- Successful registration.
- Registration validation for invalid first names.
- Registration validation for invalid last names.
- Registration validation for invalid email addresses.
- Successful login with valid credentials.
- Unsuccessful login with incorrect credentials.

See `TESTING_GUIDE.txt` for additional testing instructions.

## Important Notes

This project was developed for educational purposes as part of CSC 3800. The authentication and database examples follow the course assignment requirements and are not intended for production use.

The SHA-1 password hashing approach and other simplified security practices should be replaced with modern secure alternatives before any real-world deployment.
