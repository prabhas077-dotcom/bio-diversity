<?php
$page_title = "Login";
require_once '../includes/config.php';
require_once '../includes/auth_check.php';
require_once '../functions/auth.php';
require_once '../functions/validation.php';
require_once '../functions/helpers.php';

requireGuest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = sanitizeInput($_POST['login_input'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($loginInput) || empty($password)) {
        $_SESSION['error_message'] = "Please fill in all fields";
    } else {
        $result = loginUser($loginInput, $password);
        if ($result['success']) {
            $_SESSION['success_message'] = $result['message'];
            header("Location: " . SITE_URL . "dashboard/index.php");
            exit();
        } else {
            $_SESSION['error_message'] = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Login</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2>Login to <?php echo SITE_NAME; ?></h2>
            
            <?php displayError(); ?>
            <?php displaySuccess(); ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="login_input">Username or Email:</label>
                    <input type="text" id="login_input" name="login_input" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            
            <p class="auth-link">Don't have an account? <a href="signup.php">Sign up here</a></p>
            <p class="auth-link"><a href="../index.php">← Back to Home</a></p>
        </div>
    </div>
</body>
</html>