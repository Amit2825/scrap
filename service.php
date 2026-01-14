<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services | Scrap Collection</title>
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
            <a href="service.php" class="active">Services</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</header>

<main class="section container">
    <div class="info-section">
        <h2 class="section-title">Our Services</h2>

        <ul class="services-list">
            <li class="service-item" onclick="showServiceDetails('Pickup Service from Your Doorstep')">
                <h3>Pickup Service from Your Doorstep</h3>
                <p>
                    We offer a convenient pickup service that allows you to sell your scrap 
                    without leaving your home. Our team will come to your location, making the 
                    process hassle-free and efficient.
                </p>
            </li>

            <li class="service-item" onclick="showServiceDetails('Quick Request Approvals')">
                <h3>Quick Request Approvals</h3>
                <p>
                    We understand that time is valuable. Our quick request approval process 
                    ensures you receive a prompt response, so you can sell your scrap without delays.
                </p>
            </li>

            <li class="service-item" onclick="showServiceDetails('Weight-based Fair Pricing')">
                <h3>Weight-based Fair Pricing</h3>
                <p>
                    Our pricing is transparent and fair. We calculate the value based on the 
                    type and weight of the scrap, so you always get a good deal.
                </p>
            </li>

            <li class="service-item" onclick="showServiceDetails('Instant Payments')">
                <h3>Instant Payments</h3>
                <p>
                    After collection and verification, we provide instant payments so you don’t 
                    have to wait for your money.
                </p>
            </li>

            <li class="service-item" onclick="showServiceDetails('Bulk Resale to Partner Companies')">
                <h3>Bulk Resale to Partner Companies</h3>
                <p>
                    We work with trusted partner companies who buy scrap in bulk. This helps 
                    us offer you competitive prices and ensures your scrap is recycled responsibly.
                </p>
            </li>
        </ul>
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
function showServiceDetails(service) {
    alert("You clicked on: " + service);
}
</script>

</body>
</html>
