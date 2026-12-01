
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "config/database.php";

$stmt = $pdo->prepare(
    "SELECT id, full_name, email, created_at
     FROM users
     WHERE id = ?"
);

$stmt->execute([$_SESSION["user_id"]]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}

$pageTitle = "Member Dashboard | UNCP ACM";
include "includes/header.php";
?>

<!-- Dashboard Welcome -->
<section class="hero">
    <div class="container hero-content">

        <div class="hero-label">UNCP ACM Member Portal</div>

        <h1>
            Welcome, <?php echo htmlspecialchars($user["full_name"]); ?>!
        </h1>

        <p>
            Welcome to your member dashboard.
            Stay connected with chapter activities and opportunities.
        </p>

    </div>
</section>

<!-- Dashboard Content -->
<section class="section">
    <div class="container">

        <h2>Member Overview</h2>

        <p class="muted section-intro">
            Manage your account and explore what the UNCP ACM community offers.
        </p>

        <div class="cards">

            <div class="card">
                <h3>Membership</h3>
                <p>Account registration completed.</p>
                <p class="muted">UNCP ACM Community</p>
            </div>

            <div class="card">
                <h3>Member Information</h3>
                <p>
                    Name:
                    <?php echo htmlspecialchars($user["full_name"]); ?>
                </p>

                <p>
                    Email:
                    <?php echo htmlspecialchars($user["email"]); ?>
                </p>
            </div>

            <div class="card">
                <h3>Account Created</h3>
                <p>
                    <?php
                    echo date(
                        "F j, Y",
                        strtotime($user["created_at"])
                    );
                    ?>
                </p>
                <p class="muted">Your registration date</p>
            </div>

        </div>
    </div>
</section>

<!-- Quick Links -->
<section class="section" style="background:white;">
    <div class="container">

        <h2>Explore UNCP ACM</h2>

        <div class="cards">

            <div class="card">
                <h3>Upcoming Activities</h3>
                <p>
                    Discover workshops, programming sessions,
                    and technology discussions.
                </p>
                <a href="events.php" class="btn">View Events</a>
            </div>

            <div class="card">
                <h3>Membership Benefits</h3>
                <p>
                    Explore learning opportunities and ways
                    to participate in the chapter.
                </p>
                <a href="membership.php" class="btn">Learn More</a>
            </div>

            <div class="card">
                <h3>Contact the Chapter</h3>
                <p>
                    Have a question or want to learn more?
                    Visit our contact page.
                </p>
                <a href="contact.php" class="btn">Contact Us</a>
            </div>

        </div>

        <div style="margin-top:35px;">
            <a href="logout.php" class="btn">
                Log Out
            </a>
        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>
