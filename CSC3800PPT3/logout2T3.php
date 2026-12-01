
<?php
// Created by Jonathan Harmon on November 16, 2026.
// Part 2 - Task 3: Logout and destroy the session.

session_start();

// Remove all session variables.
$_SESSION = array();

// Destroy the session.
session_destroy();

// Return to the login page.
header("Location: login2T3.html?msg=" .
       urlencode("You have successfully logged out."));
exit;
?>
