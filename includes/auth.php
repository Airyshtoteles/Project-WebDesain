<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /project1/login.php");
    exit();
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}

// Function to restrict page to admin only
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: /project1/pages/dashboard.php?error=unauthorized");
        exit();
    }
}
?>