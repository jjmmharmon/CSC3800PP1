
<?php
session_start();

require_once "config/database.php";

$pageTitle = "Contact | UNCP ACM";

$success = "";
$error = "";

$name = "";
$email = "";
$subject = "";
$message = "";

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Process contact form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");
    $csrfToken = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $csrfToken)) {
        $error = "Invalid form submission. Please refresh the page and try again.";

    } elseif (
        $name === "" ||
        $email === "" ||
        $subject === "" ||
        $message === ""
    ) {
        $error = "Please complete all fields.";

    } elseif (
        strlen($name) > 100 ||
        strlen($email) > 150 ||
        strlen($subject) > 150 ||
        strlen($message) > 10000
    ) {
        $error = "One or more fields exceed the allowed length.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } else {

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO messages (name, email, subject, message)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                $subject,
                $message
            ]);

            // Generate a new token after successful submission
            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

            $_SESSION["contact_success"] =
                "Your message has been submitted successfully! Thank you for contacting UNCP ACM.";

            header("Location: contact.php");
            exit;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Unable to submit your message right now. Please try again.";
        }
    }
}

// Display success message
if (isset($_SESSION["contact_success"])) {
    $success = $_SESSION["contact_success"];
    unset($_SESSION["contact_success"]);
}

include "includes/header.php";
?>

<!-- CONTACT HERO -->
<section class="hero">
    <div class="container hero-content">

        <span class="hero-label">We Would Love to Hear From You</span>

        <h1>Contact UNCP ACM</h1>

        <p>
            Have questions about membership, chapter activities,
            or computing opportunities? Send us a message.
            We welcome your questions and feedback.
        </p>

    </div>
</section>

<!-- CONTACT INFORMATION -->
<section class="section">
    <div class="container">

        <div class="section-intro">
            <h2>Get in Touch</h2>

            <p>
                Whether you are interested in joining, participating
                in activities, or learning more about our chapter,
                we're here to help.
            </p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Membership Questions</h3>

                <p>
                    Interested in becoming a member?
                    Contact us to learn more about getting involved
                    with UNCP ACM.
                </p>
            </div>

            <div class="card">
                <h3>Events and Activities</h3>

                <p>
                    Have questions about workshops, chapter meetings,
                    or upcoming activities? Send us your questions.
                </p>
            </div>

            <div class="card">
                <h3>General Questions</h3>

                <p>
                    Have an idea, suggestion, or question about
                    our chapter? We would be happy to hear from you.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT FORM -->
<section class="section">
    <div class="container">

        <div class="section-intro">
            <h2>Send Us a Message</h2>

            <p>
                Complete the form below and submit your message
                through our website.
            </p>
        </div>

        <?php if ($success !== ""): ?>
            <div class="card" style="border-left: 5px solid #16a34a; margin-bottom: 25px;">
                <h3>Message Sent</h3>
                <p>
                    <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="card" style="border-left: 5px solid #dc2626; margin-bottom: 25px;">
                <h3>Unable to Send Message</h3>
                <p>
                    <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
                </p>
            </div>
        <?php endif; ?>

        <div class="card">

            <form action="contact.php" method="post">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, 'UTF-8'); ?>"
                >

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    maxlength="100"
                    value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                    autocomplete="name"
                    required
                >

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    maxlength="150"
                    value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                    autocomplete="email"
                    required
                >

                <label for="subject">Subject</label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="What is your message about?"
                    maxlength="150"
                    value="<?php echo htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'); ?>"
                    required
                >

                <label for="message">Your Message</label>

                <textarea
                    id="message"
                    name="message"
                    placeholder="Write your message here..."
                    maxlength="10000"
                    rows="7"
                    required
                ><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>

                <button type="submit" class="btn">
                    Send Message
                </button>

            </form>

        </div>

    </div>
</section>

<!-- CONTACT CTA -->
<section class="hero">
    <div class="container hero-content">

        <h2>Become Part of Our Community</h2>

        <p>
            Explore computing, develop technical skills,
            and connect with fellow students at UNCP.
        </p>

        <a href="membership.php" class="btn btn-light">
            Explore Membership
        </a>

    </div>
</section>

<?php include "includes/footer.php"; ?>
