
<?php
// Created by Jonathan Harmon on November 22, 2026.
// Task 4: Login using SHA-1 and Salt.

session_start();

// Only accept information submitted through POST.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: loginSalt.html");
    exit;
}

// Get the submitted username and password.
$uName = trim($_POST["uName"] ?? "");
$pw = $_POST["pw"] ?? "";

try {

    // Connect to the ACMJonathan database.
    $conID = new PDO(
        "mysql:host=localhost;dbname=ACMJonathan;charset=utf8mb4",
        "root",
        ""
    );

    $conID->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Find the username, stored password hash, and salt.
    $SQL = "SELECT MemberNo, UserName, PassWord, Salt
            FROM memberpw2
            WHERE UserName = :username";

    $stmt = $conID->prepare($SQL);

    $stmt->execute([
        ":username" => $uName
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check whether the username exists.
    if ($row) {

        // Calculate SHA-1 using the submitted password and stored salt.
        $hashedPassword = sha1($pw . $row["Salt"]);

        // Compare the calculated hash with the stored hash.
        if (hash_equals($row["PassWord"], $hashedPassword)) {

            // Regenerate the session ID after successful login.
            session_regenerate_id(true);

            $_SESSION["username"] = $row["UserName"];
            $_SESSION["memberno"] = $row["MemberNo"];

            // Redirect to the salted member information page.
            header("Location: memberInfoSalt.php");
            exit;

        }
    }

    // Show an error if the username or password is incorrect.
    header("Location: loginSalt.html?msg=" .
           urlencode("Invalid username or password."));
    exit;

} catch (PDOException $e) {

    // Avoid displaying database details to users.
    die("Database error. Please try again later.");

}
?>
