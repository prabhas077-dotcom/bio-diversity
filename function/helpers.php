<?php
// Sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Display error messages
function displayError() {
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
}

// Display success messages
function displaySuccess() {
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
}

// Redirect function
function redirect($url) {
    header("Location: " . SITE_URL . $url);
    exit();
}

// Get page title
function getPageTitle($page) {
    $titles = [
        'home' => 'Welcome',
        'about' => 'About Us',
        'contact' => 'Contact Us',
        'login' => 'Login',
        'signup' => 'Sign Up',
        'dashboard' => 'Dashboard'
    ];
    return $titles[$page] ?? 'Page';
}
?>