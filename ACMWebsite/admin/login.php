
<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

session_start();

require_once "../config/database.php";

echo "<h2>UNCP ACM Admin Login Test</h2>";
echo "<p>PHP is running.</p>";

$stmt = $pdo->query("SELECT COUNT(*) FROM admins");
$count = $stmt->fetchColumn();

echo "<p>Database connection successful.</p>";
echo "<p>Administrator accounts found: " . $count . "</p>";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM admins WHERE email = ?"
    );

    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["full_name"];
        $_SESSION["admin_email"] = $admin["email"];

        echo "<p>Admin login successful!</p>";
        echo '<p><a href="dashboard.php">Continue to Dashboard</a></p>';

    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>UNCP ACM Admin Login</title>
</head>
<body>

<h2>Administrator Login</h2>

<?php if ($error !== ""): ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<form method="POST">
    <p>
        Email:
        <input type="email" name="email" required>
    </p>

    <p>
        Password:
        <input type="password" name="password" required>
    </p>

    <button type="submit">Login</button>
</form>

</body>
</html>
