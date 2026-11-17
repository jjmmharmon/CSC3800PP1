<?php
// This program is created by Jonathan Harmon on November 12, 2026
// Part 2 Member login and profile redirect

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login2T1.html");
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
$sql = "SELECT memberPW.MemberNo
        FROM memberPW
        WHERE memberPW.UserName='$uName'
        AND memberPW.PassWord=SHA1('$pw')";

$result = $conID->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $memberNo = $row["MemberNo"];

    $result->close();
    $conID->close();

    // Send the authenticated member to their profile page.
    header("Location: memberInfo2T1.php?memberno=" . urlencode((string)$memberNo));
    exit;

} else {
    if ($result) {
        $result->close();
    }

    $conID->close();

    header("Location: login2T1.html?error=" .
        urlencode("User name or password is wrong. Try again."));
    exit;
}
?>