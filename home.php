<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scrap Collection | Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            Scrap<span>Collection</span>
        </div>

        <nav class="main-nav">
            <a href="about.php">About Us</a>
            <a href="service.php">Services</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="sell_scrap.php" class="btn btn-primary">Sell Scrap</a>
            <a href="past_request.php" class="btn btn-secondary">Past Requests</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</header>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <p class="hero-tag">Easy · Fast · Eco–Friendly</p>
            <h1>Turn Your Scrap into Value & Save the Environment</h1>
            <p class="hero-subtitle">
                Schedule a pickup in just a few clicks. We handle the rest — 
                from collection to responsible recycling.
            </p>
            <div class="hero-actions">
                <a href="sell_scrap.php" class="btn btn-primary btn-lg">Sell Scrap Now</a>
                <a href="service.php" class="btn btn-ghost">View Our Services</a>
            </div>
        </div>
    </section>

    <!-- Highlight / Info Strip -->
    <section class="info-strip">
        <div class="container info-strip-inner">
            <div class="info-item">
                ♻️ Verified Recycling
            </div>
            <div class="info-item">
                🚚 Doorstep Pickup
            </div>
            <div class="info-item">
                💰 Instant Payment
            </div>
        </div>
    </section>

    <!-- About + Services + Contact -->
    <section class="section container">
        <div class="grid-2">
            <div>
                <h2 class="section-title">About Us</h2>
                <p>
                    We are dedicated to collecting scrap materials and promoting recycling and sustainability.
                    Our mission is to reduce waste, support cleaner surroundings, and help build a greener future.
                </p>
                <p>
                    From households to businesses, we provide a simple and transparent way to sell scrap at fair prices.
                </p>
            </div>

            <div>
                <h2 class="section-title">Our Services</h2>
                <ul class="list">
                    <li>🏠 Residential Scrap Collection</li>
                    <li>🏢 Commercial Scrap Collection</li>
                    <li>💻 Electronic Waste Disposal</li>
                    <li>🔩 Metal Recycling & Sorting</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section container">
        <div class="contact-card">
            <h2 class="section-title">Contact Us</h2>
            <p>If you have scrap to collect or want to learn more about our services, reach out to us:</p>
            <div class="contact-details">
                <p><strong>Email:</strong> info@scrapcollection.com</p>
                <p><strong>Phone:</strong> +91 98765 4321</p>
            </div>
            <a href="contact.php" class="btn btn-primary">Get in Touch</a>
        </div>
    </section>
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

</body>
</html>
