
<?php
// Created by Jonathan Harmon on November 16, 2026.
// Part 2 - Task 3: Login using PHP sessions.

session_start();

// Only accept information submitted through POST.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login2T3.html");
    exit;
}

// Get the submitted username and password.
$uName = trim($_POST["uName"] ?? "");
$pw = $_POST["pw"] ?? "";

// Connect to the ACMJonathan database.
$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

// Check the username and password.
$sql = "SELECT MemberNo
        FROM memberPW
        WHERE UserName='$uName'
        AND PassWord=SHA1('$pw')";

$result = $conID->query($sql);

// Check whether the login information is correct.
if ($result && $result->num_rows > 0) {

    // Get the member number for the logged-in user.
    $row = $result->fetch_assoc();
    $memberNo = $row["MemberNo"];

    // Close the database connection.
    $result->close();
    $conID->close();

    // Generate a new session ID after successful login.
    session_regenerate_id(true);

    // Store the user's information in the session.
    $_SESSION["username"] = $uName;
    $_SESSION["memberno"] = $memberNo;

    // Redirect to the member information page.
    header("Location: memberInfo2T3.php");
    exit;

} else {

    // Login failed.
    if ($result) {
        $result->close();
    }

    $conID->close();

    header("Location: login2T3.html?msg=" .
           urlencode("Invalid username or password."));
    exit;
}
?>
