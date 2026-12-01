
<?php
session_start();

// Remove only administrator session information
unset(
    $_SESSION["admin_id"],
    $_SESSION["admin_name"],
    $_SESSION["admin_email"],
    $_SESSION["admin_csrf"]
);

// Regenerate session ID
session_regenerate_id(true);

// Return to admin login
header("Location: login.php");
exit;
?>
