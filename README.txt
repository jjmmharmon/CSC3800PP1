# CSC 3800 – Project Part 1: ACM Registration and Login System

## Project Overview
This project is a simple ACM registration and login system built using HTML, JavaScript, PHP, and MySQL. Users can create an account, save their information, and log in with their credentials.

## Project Files
- `register.html` – Registration form.
- `register.php` – Saves new user information.
- `login.html` – Login page.
- `login.php` – Checks user login information.
- `task2_database.sql` – Creates the database and tables.
- `TESTING_GUIDE.txt` – Testing instructions.

## Technologies
- HTML and JavaScript
- PHP
- MySQL
- XAMPP
- GitHub

## How to Run
1. Open XAMPP and start Apache and MySQL.
2. Place the `CSC3800PP1` folder inside `C:\xampp\htdocs\`.
3. Open phpMyAdmin and import `task2_database.sql`.
4. Open `http://localhost/CSC3800PP1/login.html`.
5. Register an account and test the login.

## Validation and Testing
The registration form checks that:
- First and last names contain only letters.
- Email addresses end in `@uncp.edu`.
- All required fields are completed.

Login testing includes:
- Successful login with correct credentials.
- Unsuccessful login with incorrect credentials.
