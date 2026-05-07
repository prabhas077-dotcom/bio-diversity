<nav class="navbar">
    <div class="nav-brand">
        <a href="<?php echo SITE_URL; ?>index.php"><?php echo SITE_NAME; ?></a>
    </div>
    <ul class="nav-menu">
        <li><a href="<?php echo SITE_URL; ?>index.php">Home</a></li>
        <li><a href="<?php echo SITE_URL; ?>about.php">About</a></li>
        <li><a href="<?php echo SITE_URL; ?>contact.php">Contact</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="<?php echo SITE_URL; ?>dashboard/index.php">Dashboard</a></li>
            <li><a href="<?php echo SITE_URL; ?>auth/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        <?php else: ?>
            <li><a href="<?php echo SITE_URL; ?>auth/login.php">Login</a></li>
            <li><a href="<?php echo SITE_URL; ?>auth/signup.php">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>
<main>