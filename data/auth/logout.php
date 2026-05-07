<?php
require_once '../includes/config.php';
require_once '../functions/auth.php';
require_once '../functions/helpers.php';

$result = logoutUser();

if ($result['success']) {
    $_SESSION['success_message'] = $result['message'];
}

header("Location: " . SITE_URL . "index.php");
exit();
?>