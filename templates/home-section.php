<section class="hero-section">
    <div class="hero-content">
        <h1>Welcome to <?php echo SITE_NAME; ?></h1>
        <p>A secure authentication system built with PHP</p>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="welcome-message">
                <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <a href="<?php echo SITE_URL; ?>dashboard/index.php" class="btn btn-primary">Go to Dashboard</a>
            </div>
        <?php else: ?>
            <div class="cta-buttons">
                <a href="<?php echo SITE_URL; ?>auth/login.php" class="btn btn-primary">Login</a>
                <a href="<?php echo SITE_URL; ?>auth/signup.php" class="btn btn-secondary">Sign Up</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="features-section">
    <h2>Features</h2>
    <div class="features-grid">
        <div class="feature-card">
            <h3>Secure Authentication</h3>
            <p>Password hashing and session management for secure user authentication.</p>
        </div>
        <div class="feature-card">
            <h3>User Dashboard</h3>
            <p>Personalized dashboard for authenticated users.</p>
        </div>
        <div class="feature-card">
            <h3>Protected Routes</h3>
            <p>Route protection ensuring only logged-in users can access certain areas.</p>
        </div>
    </div>
</section>