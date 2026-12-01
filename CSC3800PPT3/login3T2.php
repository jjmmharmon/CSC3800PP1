
<?php
// Created by Jonathan Harmon on November 22, 2026.
// Task 2: Preventing SQL Injection using PDO.

session_start();

// Only accept information submitted through POST.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login3T2.html");
    exit;
}

// Get the submitted username and password.
$uName = trim($_POST["uName"] ?? "");
$pw = $_POST["pw"] ?? "";

try {
    // Connect to the ACMJonathan database using PDO.
    $conID = new PDO(
        "mysql:host=localhost;dbname=ACMJonathan;charset=utf8mb4",
        "root",
        ""
    );

    $conID->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare the SQL statement.
    $SQL = "SELECT * FROM memberPW
            WHERE UserName = :username
            AND PassWord = SHA1(:password)";

    $stmt = $conID->prepare($SQL);

    // Execute the statement with the submitted values.
    $stmt->execute([
        ":username" => $uName,
        ":password" => $pw
    ]);

    // Check whether the login information is correct.
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // Generate a new session ID.
        session_regenerate_id(true);

        // Store the user's information.
        $_SESSION["username"] = $row["UserName"];
        $_SESSION["memberno"] = $row["MemberNo"];

        // Redirect to the member information page.
        header("Location: memberInfo2T3.php");
        exit;
    } else {
        // Login failed.
        header("Location: login3T2.html?msg=" .
               urlencode("Invalid username or password."));
        exit;
    }

} catch (PDOException $e) {
    die("Database error. Please try again later.");
}
?>
