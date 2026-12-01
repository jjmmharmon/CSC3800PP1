
<?php
// Created by Jonathan Harmon on November 16, 2026.
// Part 2 - Task 3: Display member information using PHP sessions.

session_start();

// Check whether the user is logged in.
if (!isset($_SESSION["username"]) || !isset($_SESSION["memberno"])) {
    header("Location: login2T3.html?msg=" .
           urlencode("Please login to view your information."));
    exit;
}

// Get the member number from the session.
$memberNo = (int) $_SESSION["memberno"];

// Connect to the ACMJonathan database.
$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

// Retrieve the logged-in member's information.
$sql = "SELECT MemberNo, FirstName, LastName, Deposit
        FROM member
        WHERE MemberNo = $memberNo";

$result = $conID->query($sql);

if (!$result) {
    die("Query error: " . $conID->error);
}

// Check whether member information was found.
if ($result->num_rows == 0) {
    $result->close();
    $conID->close();
    exit("Member information is not available.");
}

// Get the member's information.
$row = $result->fetch_assoc();

$memberNo = $row["MemberNo"];
$fName = $row["FirstName"];
$lName = $row["LastName"];
$deposit = $row["Deposit"];

// Close the database connection.
$result->close();
$conID->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Information - Task 3</title>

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
            width: 60%;
            border-collapse: collapse;
            margin: 25px 0;
            background-color: white;
            font-size: 18px;
            text-align: left;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        a {
            color: #0645ad;
        }
    </style>
</head>

<body>

    <h1>Member Information</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["username"]); ?>!
    </p>

    <table>
        <tr>
            <th>Member Number</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Deposit</th>
        </tr>

        <tr>
            <td><?php echo htmlspecialchars((string)$memberNo); ?></td>
            <td><?php echo htmlspecialchars($fName); ?></td>
            <td><?php echo htmlspecialchars($lName); ?></td>
            <td><?php echo htmlspecialchars((string)$deposit); ?></td>
        </tr>
    </table>

    <p>
        <a href="logout2T3.php">Logout</a>
    </p>

</body>
</html>
