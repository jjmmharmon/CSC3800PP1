
<?php
session_start();
require_once "config/database.php";

$pageTitle = "Register | UNCP ACM";
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullName = trim($_POST["full_name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    if ($fullName === "" || $email === "" || $password === "") {
        $error = "Please complete all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, password)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([$fullName, $email, $hashedPassword]);

            $success = "Registration successful! You can now log in.";
        }
    }
}

include "includes/header.php";
?>

<section class="section">
    <div class="container">
        <h2 style="text-align:center;">Create Your Account</h2>
        <p class="muted" style="text-align:center;">
            Join the UNCP ACM community.
        </p>

        <?php if ($error): ?>
            <p style="color:red; text-align:center;">
                <?php echo htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p style="color:green; text-align:center;">
                <?php echo htmlspecialchars($success); ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name"
                   maxlength="100" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   maxlength="150" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   minlength="8" required>

            <button type="submit" class="btn">Register</button>

            <p style="margin-top:15px;">
                Already have an account?
                <a href="login.php">Log in here</a>
            </p>
        </form>
    </div>
</section>

<?php include "includes/footer.php"; ?>
