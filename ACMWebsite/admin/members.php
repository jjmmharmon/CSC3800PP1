
<?php
session_start();

require_once "../config/database.php";

// Make sure administrator is logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Retrieve registered members
$stmt = $pdo->query(
    "SELECT id, full_name, email, created_at
     FROM users
     ORDER BY created_at DESC"
);

$members = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Members | UNCP ACM</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header style="background:#14243a;color:white;padding:25px;">
    <div class="container">
        <h1>Member Management</h1>
        <p>UNCP ACM Administration</p>

        <nav>
            <a href="dashboard.php" style="color:white;">Dashboard</a> |
            <a href="messages.php" style="color:white;">Messages</a> |
            <a href="logout.php" style="color:white;">Logout</a>
        </nav>
    </div>
</header>

<main class="section">
    <div class="container">

        <h2>Registered Members</h2>

        <p class="muted">
            Total Members: <?php echo count($members); ?>
        </p>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;background:white;">

                <thead>
                    <tr style="background:#dbeafe;">
                        <th style="padding:12px;text-align:left;">ID</th>
                        <th style="padding:12px;text-align:left;">Name</th>
                        <th style="padding:12px;text-align:left;">Email</th>
                        <th style="padding:12px;text-align:left;">Date Registered</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($members as $member): ?>
                        <tr>
                            <td style="padding:12px;border-bottom:1px solid #ddd;">
                                <?php echo htmlspecialchars((string)$member["id"]); ?>
                            </td>

                            <td style="padding:12px;border-bottom:1px solid #ddd;">
                                <?php echo htmlspecialchars($member["full_name"]); ?>
                            </td>

                            <td style="padding:12px;border-bottom:1px solid #ddd;">
                                <?php echo htmlspecialchars($member["email"]); ?>
                            </td>

                            <td style="padding:12px;border-bottom:1px solid #ddd;">
                                <?php echo htmlspecialchars($member["created_at"]); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="4" style="padding:15px;">
                                No registered members found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>

            </table>
        </div>

        <p style="margin-top:25px;">
            <a href="dashboard.php" class="btn">Back to Dashboard</a>
        </p>

    </div>
</main>

</body>
</html>
