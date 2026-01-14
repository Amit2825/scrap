<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scrap Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <div class="logo">
            Scrap<span>Collection</span>
        </div>

        <nav class="main-nav">
            <a href="#about">About Us</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="signup.php" class="btn btn-secondary">Sign Up</a>
            <a href="login.php" class="btn btn-primary">Login</a>
            <a href="adminlogin.php" class="btn btn-outline">Admin Login</a>
        </div>
    </div>
</header>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <p class="hero-tag">Recycle · Earn · Protect Nature</p>
            <h1>Collecting Scrap for a Greener Tomorrow</h1>
            <p class="hero-subtitle">
                Sell your scrap in a few clicks. We pick it up from your doorstep
                and ensure safe and responsible recycling.
            </p>
            <div class="hero-actions">
                <a href="login.php" class="btn btn-primary btn-lg">Sell Scrap</a>
                <a href="#about" class="btn btn-ghost">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Info Strip -->
    <section class="info-strip">
        <div class="container info-strip-inner">
            <div class="info-item">♻️ Eco-friendly recycling process</div>
            <div class="info-item">🚚 Doorstep pickup service</div>
            <div class="info-item">💰 Fair & quick payment</div>
        </div>
    </section>

    <!-- About + Services -->
    <section class="section container">
        <div class="grid-2">
            <div id="about">
                <h2 class="section-title">About Us</h2>
                <p>
                    We are dedicated to collecting scrap materials to promote recycling
                    and sustainability. Our mission is to reduce waste and help the
                    environment by making scrap selling simple and transparent.
                </p>
                <p>
                    Whether you are a homeowner or a business, you can schedule pickup
                    and get the best value for your scrap.
                </p>
            </div>

            <div id="services">
                <h2 class="section-title">Our Services</h2>
                <ul class="list">
                    <li>🏠 Residential Scrap Collection</li>
                    <li>🏢 Commercial Scrap Collection</li>
                    <li>💻 Electronic Waste Disposal</li>
                    <li>🔩 Metal Recycling</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section class="section container" id="contact">
        <div class="contact-card">
            <h2 class="section-title">Contact Us</h2>
            <p>
                If you have scrap to collect or want to learn more about our services,
                feel free to reach out to us.
            </p>
            <div class="contact-details">
                <p><strong>Email:</strong> info@scrapcollection.com</p>
                <p><strong>Phone:</strong> 987654321</p>
            </div>
            <a href="login.php" class="btn btn-primary">Start Selling Scrap</a>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <p>&copy; 2025 AMIT & ADITYA. All rights reserved.</p>
        <div class="footer-links">
            <a href="#about">About</a>
            <a href="#services">Services</a>
            <a href="#contact">Contact</a>
        </div>
    </div>
</footer>

</body>
</html>
