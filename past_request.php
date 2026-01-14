<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT req_id, material, weight, image_path, pick_address, request_date, approved_date, picked_date, status_id 
          FROM scrap_req 
          WHERE user_id = ? 
          ORDER BY request_date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$status_labels = [
    1 => "Pending",
    2 => "Approved",
    3 => "Picked"
];

$status_class_map = [
    1 => "status-pending",
    2 => "status-approved",
    3 => "status-picked"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Scrap Requests | Scrap Collection</title>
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
            <a href="contact.php">Contact</a>
        </nav>

        <div class="nav-actions">
            <a href="sell_scrap.php" class="btn btn-primary">Sell Scrap</a>
            <a href="past_request.php" class="btn btn-secondary">Past Requests</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</header>

<main class="section container">
    <div class="info-section">
        <div class="requests-header">
            <div class="requests-header-left">
                <h2 class="section-title">My Scrap Requests</h2>
                <p class="requests-subtitle">
                    Track the status of your previous scrap pickup requests.
                </p>
            </div>
            <div class="requests-header-actions">
                <a href="home.php" class="btn btn-secondary">Home</a>
                <a href="sell_scrap.php" class="btn btn-primary">New Request</a>
            </div>
        </div>

        <?php if ($result->num_rows === 0): ?>
            <p class="empty-state">
                You haven’t submitted any scrap requests yet.  
                <a href="sell_scrap.php">Create your first request.</a>
            </p>
        <?php else: ?>
            <div class="request-list">
                <?php while ($row = $result->fetch_assoc()): 
                    $status_id = (int)$row['status_id'];
                    $status_label = $status_labels[$status_id] ?? "Unknown";
                    $status_class = $status_class_map[$status_id] ?? "";
                ?>
                    <div class="request-card">
                        <?php if (!empty($row['image_path'])): ?>
                            <div class="request-image">
                                <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Scrap Image">
                            </div>
                        <?php endif; ?>

                        <div class="request-body">
                            <div class="request-title-row">
                                <h3 class="request-title">
                                    <?php echo htmlspecialchars($row['material']); ?>
                                    – <?php echo htmlspecialchars($row['weight']); ?> kg
                                </h3>
                                <span class="status-badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($status_label); ?>
                                </span>
                            </div>

                            <p class="request-address">
                                <strong>Pickup Address:</strong>
                                <?php echo htmlspecialchars($row['pick_address']); ?>
                            </p>

                            <div class="request-dates">
                                <span><strong>Requested:</strong> <?php echo htmlspecialchars($row['request_date']); ?></span>
                                <span><strong>Approved:</strong> 
                                    <?php echo !empty($row['approved_date']) ? htmlspecialchars($row['approved_date']) : "-"; ?>
                                </span>
                                <span><strong>Picked:</strong> 
                                    <?php echo !empty($row['picked_date']) ? htmlspecialchars($row['picked_date']) : "-"; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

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

</body>
</html>
