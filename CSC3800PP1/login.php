<?php
// This program is created by Jonathan Harmon on November 9, 2026.
// NOTE: This version follows the intentionally insecure requirements for
// Project Part 1. SQL injection and SHA-1 weaknesses will be addressed later.

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.html");
    exit;
}

// Get the username and password from login.html.
$uName = $_POST["uName"] ?? "";
$pw = $_POST["pw"] ?? "";

// Connect to the ACMJonathan database.
$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

// Check the username and SHA-1 password against memberPW.
$sql = "SELECT memberPW.MemberNo, member.FirstName, member.LastName
        FROM memberPW
        LEFT JOIN member ON memberPW.MemberNo = member.MemberNo
        WHERE memberPW.UserName='$uName'
        AND memberPW.PassWord=SHA1('$pw')";

$result = $conID->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $memberNo = $row["MemberNo"];

    if (!empty($row["FirstName"]) && !empty($row["LastName"])) {
        $fullName = htmlspecialchars($row["FirstName"] . " " . $row["LastName"]);
        echo "<h1>Welcome, " . $fullName . "!</h1>";
    } else {
        echo "<h1>Welcome Member, Member Number: " . htmlspecialchars((string)$memberNo) . "</h1>";
    }
} else {
    $conID->close();
    header("Location: login.html?error=" . urlencode("User name or password is wrong. Try again."));
    exit;
}

$conID->close();
?>
