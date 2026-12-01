
<?php
session_start();
require_once "config/database.php";

$pageTitle = "Login | UNCP ACM";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT id, full_name, email, password FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["full_name"];
        $_SESSION["user_email"] = $user["email"];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Invalid email or password.";
    }
}

include "includes/header.php";
?>

<section class="section">
    <div class="container">
        <h2 style="text-align:center;">Member Login</h2>

        <p class="muted" style="text-align:center;">
            Log in to access your UNCP ACM account.
        </p>

        <?php if ($error): ?>
            <p style="color:red; text-align:center;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password"
                   name="password" required>

            <button type="submit" class="btn">Login</button>

            <p style="margin-top:15px;">
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>
        </form>
    </div>
</section>

<?php include "includes/footer.php"; ?>
