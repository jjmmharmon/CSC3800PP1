<?php
// Created by Jonathan Harmon on November 22, 2026.
// Task 4: Logout for the salted login system.

session_start();

// Clear all session variables.
$_SESSION = array();

// Destroy the session.
session_destroy();

// Return to the salted login page.
header("Location: loginSalt.html");
exit;
?>u