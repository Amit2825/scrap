<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact | Scrap Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            Scrap<span>Collection</span>
        </div>

        <nav class="main-nav">
            <a href="home.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="service.php">Services</a>
            <a href="contact.php" class="active">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</header>

<main class="section container">
    <div class="info-section">

        <h2 class="section-title">Contact Us</h2>

        <div class="contact-card-item" onclick="showContactAlert()">
            <p><strong>Email:</strong> <a href="mailto:sellscrap@gmail.com">sellscrap@gmail.com</a></p>
            <p><strong>Phone:</strong> <a href="tel:+919876543210">+91 98765 43210</a></p>
            <p><strong>Location:</strong> Mumbai, Maharashtra, India</p>
        </div>

        <p>
            If you have any questions, feedback, or need assistance, feel free to reach out to us.  
            Our team is always ready to help!
        </p>

        <h3 class="sub-title">Send Us a Message</h3>

        <div class="contact-form-card">
            <form action="#" method="post">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>

                <div class="form-group">
                    <input type="text" name="subject" placeholder="Subject" required>
                </div>

                <div class="form-group">
                    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
            </form>
        </div>

        <h3 class="sub-title">Follow Us</h3>
        <div class="social-links">
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
        </div>

        <h3 class="sub-title">Frequently Asked Questions</h3>

        <p><strong>1. How can I sell my scrap?</strong><br>
        Contact us via email, phone, or fill out the form above. Our team will guide you.</p>

        <p><strong>2. What types of scrap do you accept?</strong><br>
        We accept metal, plastic, paper, electronics, and more.</p>

        <p><strong>3. How do you decide scrap prices?</strong><br>
        Prices depend on market rates, type of scrap, and weight.</p>

    </div>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; 2025 AMIT & ADITYA. All rights reserved.</p>
        <div class="footer-links">
            <a href="about.php">About</a>
            <a href="service.php">Services</a>
            <a href="contact.php">Contact</a>
        </div>
    </div>
</footer>

<script>
function showContactAlert() {
    alert("Feel free to reach out to us for any inquiries or support!");
}
</script>

</body>
</html>
