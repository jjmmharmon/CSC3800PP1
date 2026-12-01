
<?php
// Created by Jonathan Harmon on November 16, 2026.
// Part 2 - Task 3: Member registration.

$message = "";

// Process the registration form.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get the information submitted from the form.
    $fname = trim($_POST["fname"] ?? "");
    $lname = trim($_POST["lname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $deposit = $_POST["deposit"] ?? "";

    // Validate the submitted information.
    if (!preg_match("/^[A-Za-z]+$/", $fname) ||
        !preg_match("/^[A-Za-z]+$/", $lname)) {

        $message = "First and last names must contain letters only.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
              strtolower(substr($email, -9)) !== "@uncp.edu") {

        $message = "Please use a valid UNCP email address.";

    } elseif ($username == "" || $password == "" ||
              !is_numeric($deposit) || $deposit < 0) {

        $message = "Please complete all fields with valid information.";

    } else {

        // Connect to the ACMJonathan database.
        $conID = new mysqli("localhost", "root", "", "ACMJonathan");

        if ($conID->connect_error) {
            die("Connection failed: " . $conID->connect_error);
        }

        // Check whether the username is already being used.
        $sql = "SELECT * FROM memberPW WHERE UserName='$username'";
        $result = $conID->query($sql);

        if ($result && $result->num_rows > 0) {

            $message = "Username already taken. Choose a different username.";

        } else {

            // Hash the password using SHA-1 for this assignment.
            $hashed_password = sha1($password);

            // Insert the login information first.
            $sql1 = "INSERT INTO memberPW (UserName, PassWord, eMail)
                     VALUES ('$username', '$hashed_password', '$email')";

            if ($conID->query($sql1) === TRUE) {

                // Get the automatically generated MemberNo.
                $lastMemberNo = $conID->insert_id;

                // Insert the member's personal information.
                $sql2 = "INSERT INTO member
                         (MemberNo, FirstName, LastName, Deposit)
                         VALUES
                         ('$lastMemberNo', '$fname', '$lname', '$deposit')";

                if ($conID->query($sql2) === TRUE) {

                    $conID->close();

                    // Send the new member to the login page.
                    header("Location: login2T3.html?msg=" .
                            urlencode("Registration successful. Please login."));
                    exit;

                } else {
                    $message = "Error inserting member information: " .
                               $conID->error;

                    // Remove the login record if the profile insert fails.
                    $conID->query(
                        "DELETE FROM memberPW WHERE MemberNo='$lastMemberNo'"
                    );
                }

            } else {
                $message = "Error registering account: " . $conID->error;
            }
        }

        if ($result) {
            $result->close();
        }

        $conID->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACM Registration Page</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f8;
        }

        h1 {
            color: #222;
        }

        table {
            border-collapse: collapse;
            background-color: white;
        }

        td {
            border: 1px solid black;
            padding: 10px;
        }

        input {
            padding: 7px;
            width: 220px;
            box-sizing: border-box;
        }

        input[type="submit"],
        input[type="reset"] {
            width: auto;
            padding: 8px 16px;
            cursor: pointer;
        }

        #msg {
            color: red;
        }
    </style>

    <script>
        function validate() {
            var letters = /^[A-Za-z]+$/;

            var firstname = document.getElementById("fname").value.trim();
            if (!letters.test(firstname)) {
                alert("Not a valid First Name. Use letters only.");
                return false;
            }

            var lastname = document.getElementById("lname").value.trim();
            if (!letters.test(lastname)) {
                alert("Not a valid Last Name. Use letters only.");
                return false;
            }

            var email = document.getElementById("email").value.trim().toLowerCase();
            var atPosition = email.lastIndexOf("@");
            var domain = email.substring(atPosition + 1);

            if (atPosition < 1 || domain !== "uncp.edu") {
                alert("Please enter a valid UNCP email address ending in @uncp.edu.");
                return false;
            }

            return true;
        }
    </script>
</head>

<body>

    <h1>Registration Form</h1>

    <p id="msg">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <p>
        If you already have an account,
        <a href="login2T3.html">login here</a>.
    </p>

    <form name="myForm" onsubmit="return validate()"
          action="register2T3.php" method="post">

        <table>
            <tr>
                <td><label for="fname">First Name:</label></td>
                <td><input type="text" id="fname" name="fname" required></td>
            </tr>

            <tr>
                <td><label for="lname">Last Name:</label></td>
                <td><input type="text" id="lname" name="lname" required></td>
            </tr>

            <tr>
                <td><label for="email">Email:</label></td>
                <td><input type="email" id="email" name="email" required></td>
            </tr>

            <tr>
                <td><label for="username">Select Username:</label></td>
                <td><input type="text" id="username" name="username" required></td>
            </tr>

            <tr>
                <td><label for="password">Select Password:</label></td>
                <td><input type="password" id="password" name="password" required></td>
            </tr>

            <tr>
                <td><label for="deposit">Deposit:</label></td>
                <td><input type="number" id="deposit" name="deposit"
                           min="0" step="0.01" required></td>
            </tr>

            <tr>
                <td><input type="submit" value="Register"></td>
                <td><input type="reset" value="Reset"></td>
            </tr>
        </table>

    </form>

</body>
</html>
