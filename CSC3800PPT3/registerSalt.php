
<?php
// Created by Jonathan Harmon on November 22, 2026.
// Task 4: Register a new member using SHA-1 and Salt.

// Only accept information submitted through POST.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registerSalt.html");
    exit;
}

// Get the submitted registration information.
$uName = trim($_POST["uName"] ?? "");
$pw = $_POST["pw"] ?? "";
$eMail = trim($_POST["eMail"] ?? "");
$fName = trim($_POST["fName"] ?? "");
$lName = trim($_POST["lName"] ?? "");
$deposit = $_POST["deposit"] ?? "";

if (
    $uName === "" || $pw === "" || $eMail === "" ||
    $fName === "" || $lName === "" ||
    !is_numeric($deposit) || $deposit < 0
) {
    die("Please complete all fields with valid information.");
}

try {

    // Connect to the ACMJonathan database.
    $conID = new PDO(
        "mysql:host=localhost;dbname=ACMJonathan;charset=utf8mb4",
        "root",
        ""
    );

    $conID->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Generate a random 32-character salt.
    $salt = bin2hex(random_bytes(16));

    // Calculate the salted SHA-1 password hash.
    $hashed_password = sha1($pw . $salt);

    // Begin a transaction so both records are saved together.
    $conID->beginTransaction();

    // Insert the member's profile information into member2.
    $SQL1 = "INSERT INTO member2
             (FirstName, LastName, Deposit)
             VALUES (:fname, :lname, :deposit)";

    $stmt1 = $conID->prepare($SQL1);

    $stmt1->execute([
        ":fname" => $fName,
        ":lname" => $lName,
        ":deposit" => $deposit
    ]);

    // Get the new member number.
    $memberNo = $conID->lastInsertId();

    // Insert the login information into memberpw2.
    $SQL2 = "INSERT INTO memberpw2
             (MemberNo, UserName, PassWord, eMail, Salt)
             VALUES (:memberno, :username, :password, :email, :salt)";

    $stmt2 = $conID->prepare($SQL2);

    $stmt2->execute([
        ":memberno" => $memberNo,
        ":username" => $uName,
        ":password" => $hashed_password,
        ":email" => $eMail,
        ":salt" => $salt
    ]);

    // Save both records.
    $conID->commit();

    // Return to the login page.
    header("Location: loginSalt.html?msg=" .
           urlencode("Registration successful! Please log in."));
    exit;

} catch (PDOException $e) {

    // Undo changes if either database insert fails.
    if (isset($conID) && $conID->inTransaction()) {
        $conID->rollBack();
    }

    if ($e->getCode() == "23000") {
        die("That username or member record already exists. Please try again.");
    }

    die("Registration failed. Please check your database tables.");

} catch (Exception $e) {

    if (isset($conID) && $conID->inTransaction()) {
        $conID->rollBack();
    }

    die("Registration failed. Please try again.");

}
?>
