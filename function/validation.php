<?php
// Validate username
function validateUsername($username) {
    if (strlen($username) < 3) {
        return "Username must be at least 3 characters long";
    }
    if (strlen($username) > 50) {
        return "Username must be less than 50 characters";
    }
    if (!preg_match("/^[a-zA-Z0-9_]+$/", $username)) {
        return "Username can only contain letters, numbers, and underscores";
    }
    return true;
}

// Validate email
function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    if (strlen($email) > 100) {
        return "Email must be less than 100 characters";
    }
    return true;
}

// Validate password
function validatePassword($password) {
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters long";
    }
    if (strlen($password) > 255) {
        return "Password must be less than 255 characters";
    }
    return true;
}

// Confirm password match
function confirmPassword($password, $confirmPassword) {
    if ($password !== $confirmPassword) {
        return "Passwords do not match";
    }
    return true;
}

// Validate contact message
function validateMessage($message) {
    if (empty(trim($message))) {
        return "Message cannot be empty";
    }
    if (strlen($message) > 1000) {
        return "Message must be less than 1000 characters";
    }
    return true;
}
?>