
<?php
session_start();

require_once "../config/database.php";

// Protect dashboard
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Dashboard statistics
$totalMembers = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalMessages = $pdo->query(
    "SELECT COUNT(*) FROM messages"
)->fetchColumn();

$totalAdmins = $pdo->query(
    "SELECT COUNT(*) FROM admins"
)->fetchColumn();

// Recent members
$recentMembers = $pdo->query(
    "SELECT full_name, email, created_at
     FROM users
     ORDER BY created_at DESC
     LIMIT 5"
)->fetchAll();

// Recent messages
$recentMessages = $pdo->query(
    "SELECT name, subject, created_at
     FROM messages
     ORDER BY created_at DESC
     LIMIT 5"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | UNCP ACM</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .admin-header {
            background: #14243a;
            color: white;
            padding: 25px 0;
        }

        .admin-header p {
            margin-top: 8px;
        }

        .admin-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .admin-nav a {
            color: white;
            text-decoration: none;
        }

        .admin-nav a:hover {
            text-decoration: underline;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .stat-card h2 {
            color: #2563eb;
            font-size: 34px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .dashboard-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .dashboard-card p {
            overflow-wrap: anywhere;
        }

        .admin-link {
            display: inline-block;
            margin-top: 12px;
            color: #2563eb;
            font-weight: bold;
            text-decoration: none;
        }

        .admin-link:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<header class="admin-header">
    <div class="container">

        <h1>UNCP ACM Admin Panel</h1>

        <p>
            Welcome,
            <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!
        </p>

        <nav class="admin-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="members.php">Members</a>
            <a href="messages.php">Messages</a>
            <a href="../index.php">Public Website</a>
            <a href="logout.php">Logout</a>
        </nav>

    </div>
</header>

<main class="section">

    <div class="container">

        <h2>Dashboard Overview</h2>

        <p class="muted">
            Manage website activity and monitor UNCP ACM membership.
        </p>

        <!-- Statistics -->

        <div class="stats-grid">

            <div class="stat-card">
                <h2><?php echo $totalMembers; ?></h2>
                <p>Registered Members</p>
            </div>

            <div class="stat-card">
                <h2><?php echo $totalMessages; ?></h2>
                <p>Contact Messages</p>
            </div>

            <div class="stat-card">
                <h2><?php echo $totalAdmins; ?></h2>
                <p>Administrators</p>
            </div>

        </div>

        <!-- Management tools -->

        <h2>Administration Tools</h2>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <h3>Member Management</h3>
                <p>View registered members and their account information.</p>
                <a href="members.php" class="admin-link">
                    Manage Members →
                </a>
            </div>

            <div class="dashboard-card">
                <h3>Contact Messages</h3>
                <p>Review and manage messages submitted by website visitors.</p>
                <a href="messages.php" class="admin-link">
                    View Messages →
                </a>
            </div>

            <div class="dashboard-card">
                <h3>Public Website</h3>
                <p>Visit the public UNCP ACM chapter website.</p>
                <a href="../index.php" class="admin-link">
                    Visit Website →
                </a>
            </div>

        </div>

        <!-- Recent activity -->

        <h2 style="margin-top:45px;">Recent Activity</h2>

        <div class="dashboard-grid">

            <div class="dashboard-card">

                <h3>Recent Members</h3>

                <?php if (empty($recentMembers)): ?>
                    <p>No members registered yet.</p>
                <?php else: ?>

                    <?php foreach ($recentMembers as $member): ?>

                        <p>
                            <strong>
                                <?php echo htmlspecialchars($member["full_name"]); ?>
                            </strong><br>

                            <span class="muted">
                                <?php echo htmlspecialchars($member["email"]); ?>
                            </span><br>

                            <small>
                                <?php echo htmlspecialchars($member["created_at"]); ?>
                            </small>
                        </p>

                        <hr>

                    <?php endforeach; ?>

                <?php endif; ?>

                <a href="members.php" class="admin-link">
                    View All Members →
                </a>

            </div>

            <div class="dashboard-card">

                <h3>Recent Messages</h3>

                <?php if (empty($recentMessages)): ?>
                    <p>No messages received yet.</p>
                <?php else: ?>

                    <?php foreach ($recentMessages as $message): ?>

                        <p>
                            <strong>
                                <?php echo htmlspecialchars($message["subject"]); ?>
                            </strong><br>

                            From:
                            <?php echo htmlspecialchars($message["name"]); ?><br>

                            <small>
                                <?php echo htmlspecialchars($message["created_at"]); ?>
                            </small>
                        </p>

                        <hr>

                    <?php endforeach; ?>

                <?php endif; ?>

                <a href="messages.php" class="admin-link">
                    View All Messages →
                </a>

            </div>

        </div>

    </div>

</main>

<footer>
    <div class="container">
        <p>&copy; <?php echo date("Y"); ?> UNCP ACM Administration</p>
    </div>
</footer>

</body>
</html>
