
<?php
// Get the member number from the URL
$memberno = $_GET['memberno'] ?? null;

if (!$memberno || !ctype_digit((string)$memberno)) {
    exit("Invalid member number.");
}

$conID = new mysqli("localhost", "root", "", "ACMJonathan");

if ($conID->connect_error) {
    die("Connection failed: " . $conID->connect_error);
}

// Get the member's information
$sql = "SELECT * FROM member WHERE MemberNo = $memberno";
$result = $conID->query($sql);

if (!$result) {
    die("Query error: " . $conID->error);
}

$row = $result->fetch_assoc();

if (!$row) {
    $conID->close();
    exit("Your information is not available.");
}

$fName = $row['FirstName'];
$lName = $row['LastName'];
$deposit = $row['Deposit'];

$result->close();
$conID->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Information</title>
    <style>
        table {
            width: 50%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 18px;
            text-align: left;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>Member Information</h1>

<table>
    <tr>
        <th>Member Number</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Deposit</th>
    </tr>

    <tr>
        <td><?php echo htmlspecialchars((string)$memberno); ?></td>
        <td><?php echo htmlspecialchars($fName); ?></td>
        <td><?php echo htmlspecialchars($lName); ?></td>
        <td><?php echo htmlspecialchars((string)$deposit); ?></td>
    </tr>
</table>

</body>
</html>
