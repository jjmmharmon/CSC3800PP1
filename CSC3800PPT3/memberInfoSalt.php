
<?php
// Created by Jonathan Harmon on November 22, 2026.
// Task 4: Display member information using salted login.

session_start();

// Make sure the user is logged in.
if (!isset($_SESSION["memberno"])) {
    header("Location: loginSalt.html");
    exit;
}

try {

    // Connect to the ACMJonathan database.
    $conID = new PDO(
        "mysql:host=localhost;dbname=ACMJonathan;charset=utf8mb4",
        "root",
        ""
    );

    $conID->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Retrieve the member's information from member2.
    $SQL = "SELECT * FROM member2 WHERE MemberNo = :memberno";

    $stmt = $conID->prepare($SQL);

    $stmt->execute([
        ":memberno" => $_SESSION["memberno"]
    ]);

    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$member) {
        die("Member information not found.");
    }

} catch (PDOException $e) {
    die("Database error. Please try again later.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACM Member Information - Salt</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f8;
        }

        h1 {
            color: #333;
        }

        .member-info {
            background-color: white;
            padding: 20px;
            max-width: 450px;
            border-radius: 8px;
        }

        p {
            margin: 12px 0;
        }

        a {
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <h1>Member Information</h1>

    <div class="member-info">

        <h2>
            Welcome,
            <?php echo htmlspecialchars($member["FirstName"]); ?>!
        </h2>

        <p>
            <strong>Member Number:</strong>
            <?php echo htmlspecialchars($member["MemberNo"]); ?>
        </p>

        <p>
            <strong>First Name:</strong>
            <?php echo htmlspecialchars($member["FirstName"]); ?>
        </p>

        <p>
            <strong>Last Name:</strong>
            <?php echo htmlspecialchars($member["LastName"]); ?>
        </p>

        <p>
            <strong>Deposit:</strong>
            $<?php echo htmlspecialchars($member["Deposit"]); ?>
        </p>

        <a href="logoutSalt.php">Logout</a>

    </div>

</body>
</html>
