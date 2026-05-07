<?php
require_once __DIR__ . '/config.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error_message'] = "Please login to access this page";
        header("Location: " . SITE_URL . "auth/login.php");
        exit();
    }
}

// Redirect if already logged in
function requireGuest() {
    if (isLoggedIn()) {
        header("Location: " . SITE_URL . "dashboard/index.php");
        exit();
    }
}

// Get current user data
function getCurrentUser() {
    if (isLoggedIn()) {
        $conn = getDBConnection();
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT id, username, email, created_at FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $user;
    }
    return null;
}
?>