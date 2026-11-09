CSC 3800 Project Part 1 — Task 1 starter files

Included:
- register.html: registration form with required fields and JavaScript validation.
- login.html: login page supplied/adapted from the assignment instructions.

To use:
1. Install and start Apache and MySQL in XAMPP.
2. Copy the CSC3800PP1 folder into C:\xampp\htdocs\
3. Open http://localhost/CSC3800PP1/login.html
4. Click the register link to open the registration form.

Task 1 checks:
- First name and last name must contain letters A-Z only.
- Email must end in @uncp.edu.
- All form fields are required.
- The form submits to register.php, which will be created in Task 3.

Important:
The registration page cannot successfully save a record until the database and
register.php are completed. The PHP/database examples in the assignment are
intentionally insecure for this course exercise; do not deploy them publicly.

Task 2 database starter:
- task2_database.sql creates ACMJonathan, memberPW, and member.
- Import it in phpMyAdmin using the Import tab.
- The assignment document does not provide all mock-up personal details in readable text.
  Add the matching member rows using the values shown in your instructor's screenshots.

Task 3 PHP starter:
- register.php inserts registration data into memberPW and member.
- login.php checks the username and SHA-1 password and displays a welcome message.
- Both files connect to ACMJonathan using XAMPP's default root / blank password.
- See TESTING_GUIDE.txt for setup and screenshot steps.
