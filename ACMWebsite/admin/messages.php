
<?php
session_start();

require_once "../config/database.php";

// Protect the page
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Create CSRF token
if (empty($_SESSION["admin_csrf"])) {
    $_SESSION["admin_csrf"] = bin2hex(random_bytes(32));
}

$error = "";
$success = "";

// Handle message deletion
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["admin_csrf"], $token)) {
        $error = "Invalid request. Please try again.";
    } else {

        $messageId = filter_input(
            INPUT_POST,
            "message_id",
            FILTER_VALIDATE_INT
        );

        if (!$messageId || $messageId < 1) {
            $error = "Invalid message selected.";
        } else {

            $stmt = $pdo->prepare(
                "DELETE FROM messages WHERE id = ?"
            );

            $stmt->execute([$messageId]);

            if ($stmt->rowCount() > 0) {
                $success = "Message deleted successfully.";
            } else {
                $error = "Message could not be found.";
            }
        }
    }
}

// Retrieve contact messages
$stmt = $pdo->query(
    "SELECT id, name, email, subject, message, created_at
     FROM messages
     ORDER BY created_at DESC"
);

$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Messages | UNCP ACM</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header style="background:#14243a;color:white;padding:25px 0;">
    <div class="container">

        <h1>Contact Message Management</h1>

        <p>UNCP ACM Administration</p>

        <nav style="display:flex;gap:20px;flex-wrap:wrap;">
            <a href="dashboard.php" style="color:white;">Dashboard</a>
            <a href="members.php" style="color:white;">Members</a>
            <a href="messages.php" style="color:white;">Messages</a>
            <a href="logout.php" style="color:white;">Logout</a>
        </nav>

    </div>
</header>

<main class="section">

    <div class="container">

        <h2>Contact Submissions</h2>

        <p class="muted">
            Total Messages: <?php echo count($messages); ?>
        </p>

        <?php if ($success !== ""): ?>
            <p style="color:green;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p style="color:red;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <?php if (empty($messages)): ?>

            <div class="card">
                <p>No contact messages have been submitted yet.</p>
            </div>

        <?php else: ?>

            <?php foreach ($messages as $message): ?>

                <div class="card" style="margin-bottom:20px;">

                    <h3>
                        <?php echo htmlspecialchars($message["subject"]); ?>
                    </h3>

                    <p>
                        <strong>From:</strong>
                        <?php echo htmlspecialchars($message["name"]); ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?php echo htmlspecialchars($message["email"]); ?>
                    </p>

                    <p>
                        <strong>Date:</strong>
                        <?php echo htmlspecialchars($message["created_at"]); ?>
                    </p>

                    <p>
                        <strong>Message:</strong>
                    </p>

                    <p style="white-space:pre-wrap;overflow-wrap:anywhere;"><?php echo htmlspecialchars($message["message"]); ?></p>

                    <form method="POST"
                          action="messages.php"
                          onsubmit="return confirm('Are you sure you want to delete this message?');">

                        <input
                            type="hidden"
                            name="message_id"
                            value="<?php echo (int)$message["id"]; ?>"
                        >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION["admin_csrf"]); ?>"
                        >

                        <button type="submit"
                                class="btn"
                                style="background:#dc2626;">
                            Delete Message
                        </button>

                    </form>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

        <p style="margin-top:25px;">
            <a href="dashboard.php" class="btn">
                Back to Dashboard
            </a>
        </p>

    </div>

</main>

</body>
</html>
