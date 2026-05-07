<?php
$page_title = "Sign Up";
require_once '../includes/config.php';
require_once '../includes/auth_check.php';
require_once '../functions/auth.php';
require_once '../functions/validation.php';
require_once '../functions/helpers.php';

requireGuest();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    $usernameValidation = validateUsername($username);
    $emailValidation = validateEmail($email);
    $passwordValidation = validatePassword($password);
    $confirmValidation = confirmPassword($password, $confirm_password);
    
    if ($usernameValidation !== true) {
        $_SESSION['error_message'] = $usernameValidation;
    } elseif ($emailValidation !== true) {
        $_SESSION['error_message'] = $emailValidation;
    } elseif ($passwordValidation !== true) {
        $_SESSION['error_message'] = $passwordValidation;
    } elseif ($confirmValidation !== true) {
        $_SESSION['error_message'] = $confirmValidation;
    } else {
        $result = registerUser($username, $email, $password);
        if ($result['success']) {
            $_SESSION['success_message'] = $result['message'] . ". Please login.";
            header("Location: login.php");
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
    <title><?php echo SITE_NAME; ?> - Sign Up</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2>Create Account</h2>
            
            <?php displayError(); ?>
            <?php displaySuccess(); ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username (min 3 characters):</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                     <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required
              </div>
                
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password (min 6 characters):</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Sign Up</button>
            </form>
            
            <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
            <p class="auth-link"><a href="../index.php">← Back to Home</a></p>
        </div>
    </div>
</body>
</html>