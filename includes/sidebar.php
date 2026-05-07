<aside class="sidebar">
    <div class="sidebar-widget">
        <h3>Quick Links</h3>
        <ul>
            <li><a href="<?php echo SITE_URL; ?>dashboard/index.php">Dashboard Home</a></li>
            <li><a href="<?php echo SITE_URL; ?>index.php">Main Site</a></li>
            <li><a href="<?php echo SITE_URL; ?>about.php">About Us</a></li>
            <li><a href="<?php echo SITE_URL; ?>contact.php">Contact Us</a></li>
        </ul>
    </div>
    
    <div class="sidebar-widget">
        <h3>User Info</h3>
        <?php if (isset($_SESSION['user_id'])): ?>
            <p><strong>Welcome:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email'] ?? 'N/A'); ?></p>
        <?php else: ?>
            <p>Please login to access more features</p>
        <?php endif; ?>
    </div>
</aside>