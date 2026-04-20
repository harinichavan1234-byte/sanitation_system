<?php include 'header.php'; ?>
<div class="public-container">
    <div class="public-section">
        <h2>Contact Us</h2>
        <div class="public-cards-grid">
            <div class="public-info-card"><h3>Phone</h3><p>Toll-Free: 1800-123-4567<br>24/7 Helpline: +91 98765 43210</p></div>
            <div class="public-info-card"><h3>Email</h3><p>support@sanitation.gov.in<br>complaints@sanitation.gov.in</p></div>
            <div class="public-info-card"><h3>Address</h3><p>Sanitation Department, Municipal Corporation, City Center, India</p></div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Sanitation System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/form.css">
</head>
<body>
    <div id="navbar"></div>

    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>We're here to help 24/7</p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Get in Touch</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Clean Street, Green City, GC 12345</p>
                    <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> support@sanitationsystem.com</p>
                    <div class="office-hours">
                        <h4>Office Hours</h4>
                        <p>Monday-Friday: 9AM-6PM<br>Saturday: 10AM-4PM<br>Sunday: Emergency Only</p>
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contactForm">
                        <input type="text" placeholder="Your Name" required>
                        <input type="email" placeholder="Your Email" required>
                        <input type="text" placeholder="Subject">
                        <textarea rows="5" placeholder="Your Message"></textarea>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">...</footer>
    <script src="../js/app.js"></script>
</body>
</html>