<?php
// This program is created by Jonathan Harmon on November 9, 2026.
// NOTE: This version follows the intentionally insecure requirements for
// Project Part 1. Do not use this code on a public or production website.

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: register.html");
    exit;
}

// Get the information submitted from register.html.
$fname = trim($_POST["fname"] ?? "");
$lname = trim($_POST["lname"] ?? "");
$email = trim($_POST["email"] ?? "");
$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";
$deposit = $_POST["deposit"] ?? "";

// Connect to the ACMJonathan database.
$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

// Check whether the username is already being used.
$sql = "SELECT * FROM memberPW WHERE UserName='$username'";
$result = $conID->query($sql);

if ($result && $result->num_rows > 0) {
    $conID->close();
    header("Location: register.html?msg=" . urlencode("Username already taken. Choose a different username."));
    exit;
}

// Hash the password using SHA-1, as required for this assignment.
$hashed_password = sha1($password);

// Add the login information first. MemberNo is generated automatically.
$sql1 = "INSERT INTO memberPW (UserName, PassWord, eMail)
         VALUES ('$username', '$hashed_password', '$email')";

if ($conID->query($sql1) === TRUE) {
    $lastMemberNo = $conID->insert_id;

    // Add the personal information using the same MemberNo.
    $sql2 = "INSERT INTO member (MemberNo, FirstName, LastName, Deposit)
             VALUES ('$lastMemberNo', '$fname', '$lname', '$deposit')";

    if ($conID->query($sql2) === TRUE) {
        $conID->close();
        header("Location: login.html?msg=" . urlencode("Registration successful. Please login."));
        exit;
    } else {
        echo "Error inserting into member: " . $conID->error;
    }
} else {
    echo "Error inserting into memberPW: " . $conID->error;
}

$conID->close();
?>
