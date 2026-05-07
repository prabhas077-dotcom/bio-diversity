<?php
$page_title = "Dashboard";
require_once '../includes/config.php';
require_once '../includes/auth_check.php';
require_once '../functions/helpers.php';

requireLogin();

$current_user = getCurrentUser();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="dashboard-wrapper">
    <?php include '../includes/sidebar.php'; ?>
    
    <div class="dashboard-content">
        <h1>Welcome to your Dashboard, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        
        <?php displaySuccess(); ?>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <h3>Account Information</h3>
                <p><strong>Username:</strong> <?php echo htmlspecialchars($current_user['username'] ?? $_SESSION['username']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($current_user['email'] ?? $_SESSION['user_email']); ?></p>
                <p><strong>Member since:</strong> <?php echo date('F j, Y', strtotime($current_user['created_at'] ?? 'now')); ?></p>
            </div>
            
            <div class="stat-card">
                <h3>Account Status</h3>
                <p>Status: <span class="badge badge-success">Active</span></p>
                <p>Last login: <?php echo date('F j, Y g:i A', $_SESSION['login_time'] ?? time()); ?></p>
            </div>
        </div>
        
        <div class="dashboard-actions">
            <h3>Quick Actions</h3>
            <div class="action-buttons">
                <a href="../index.php" class="btn btn-primary">Visit Homepage</a>
                <a href="../auth/logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>