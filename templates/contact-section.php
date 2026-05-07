<section class="contact-section">
    <div class="contact-header">
        <h1>Contact Us</h1>
        <p>Get in touch with us</p>
    </div>
    
    <div class="contact-wrapper">
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p>Have questions about our authentication system? We're here to help!</p>
            
            <div class="info-item">
                <strong>Email:</strong> support@example.com
            </div>
            <div class="info-item">
                <strong>Phone:</strong> +1 (555) 123-4567
            </div>
            <div class="info-item">
                <strong>Address:</strong> 123 Web Street, Digital City, DC 12345
            </div>
        </div>
        
        <div class="contact-form">
            <h3>Send us a Message</h3>
            
            <?php displayError(); ?>
            <?php displaySuccess(); ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>