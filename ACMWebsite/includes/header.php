
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? "UNCP ACM Chapter";
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>

<header>
    <div class="container navbar">

        <a href="index.php" class="logo">
            UNCP <span>ACM</span>
        </a>

        <button class="menu-toggle" id="menuToggle"
                aria-label="Toggle navigation" aria-expanded="false">
            ☰
        </button>

        <nav>
            <ul class="nav-links" id="navLinks">
                <?php
                $pages = [
                    "index.php" => "Home",
                    "about.php" => "About",
                    "events.php" => "Events",
                    "membership.php" => "Membership",
                    "contact.php" => "Contact"
                ];

                foreach ($pages as $file => $label):
                ?>
                    <li>
                        <a href="<?php echo $file; ?>"
                           class="<?php echo $currentPage === $file ? 'active' : ''; ?>">
                            <?php echo $label; ?>
                        </a>
                    </li>
                <?php endforeach; ?>

                <?php if (isset($_SESSION["user_id"])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li>
                        <a href="login.php"
                           class="<?php echo $currentPage === 'login.php' ? 'active' : ''; ?>">
                            Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

    </div>
</header>

<main>
