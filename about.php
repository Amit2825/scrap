<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | Scrap Collection</title>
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
            <a href="about.php" class="active">About Us</a>
            <a href="service.php">Services</a>
            <a href="contact.php">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</header>

<main class="section container">
    <div class="info-section">
        <h2 class="section-title">About Us</h2>
        <p>
            Sell Scrap is an eco-friendly platform where users can sell their household or industrial scrap 
            easily and safely. Our mission is to make recycling accessible and profitable for everyone.
        </p>

        <p>
            We buy scrap from users and resell it to verified businesses and companies who pay higher prices 
            for bulk material. By connecting sellers with buyers, we ensure that scrap is recycled responsibly 
            and efficiently.
        </p>

        <div class="about-card" onclick="showMoreInfo()">
            <strong class="card-title">Our Commitment to Sustainability</strong>
            <p>
                At Sell Scrap, we believe in sustainability. Our goal is to reduce waste and promote responsible 
                recycling practices that help protect the environment.
            </p>
        </div>

        <div class="about-card" onclick="showMoreInfo()">
            <strong class="card-title">Why Choose Us?</strong>
            <p>
                We offer easy scrap pickup, instant payments, verified buyers, and excellent customer service. 
                We make the entire experience smooth and transparent.
            </p>
        </div>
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
function showMoreInfo() {
    alert("Sell Scrap is committed to promoting recycling and sustainability.");
}
</script>

</body>
</html>
