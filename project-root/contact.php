<?php
$page_title = "Contact";
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_once 'functions/helpers.php';
require_once 'functions/validation.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    
    $messageValidation = validateMessage($message);
    
    if ($messageValidation === true) {
        $_SESSION['success_message'] = "Thank you for contacting us! We'll get back to you soon.";
        // Here you can add email sending logic
        header("Location: " . SITE_URL . "contact.php");
        exit();
    } else {
        $_SESSION['error_message'] = $messageValidation;
    }
}
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php include 'templates/contact-section.php'; ?>
<?php include 'includes/footer.php'; ?>