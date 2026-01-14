<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$material = $weight = $description = $pick_address = "";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $material = trim($_POST['material']);
    $weight = trim($_POST['weight']);
    $description = trim($_POST['description']);
    $pick_address = trim($_POST['pick_address']);
    $request_date = date('Y-m-d');
    $status_id = 1; // Default status (e.g., pending)

    // Validations
    if (empty($material)) {
        $errors[] = 'Please select a material type.';
    }
    if (!is_numeric($weight) || $weight <= 0) {
        $errors[] = 'Weight must be a positive number.';
    }
    if (strlen($description) < 5) {
        $errors[] = 'Description must be at least 5 characters long.';
    }
    if (empty($pick_address)) {
        $errors[] = 'Pickup address cannot be empty.';
    }

    // Image Upload Handling
    $image_path = '';
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $image_path = $target_dir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png'];
        if (!in_array($imageFileType, $allowed_types)) {
            $errors[] = 'Only JPG, JPEG, and PNG files are allowed.';
        }
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Image size must be less than 5MB.';
        }
        if (empty($errors) && !move_uploaded_file($_FILES['image']['tmp_name'], $image_path)) {
            $errors[] = 'Failed to upload image.';
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO scrap_req (material, weight, description, image_path, pick_address, request_date, user_id, status_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('sissssii', $material, $weight, $description, $image_path, $pick_address, $request_date, $user_id, $status_id);

        if ($stmt->execute()) {
            echo "<script>alert('Scrap request submitted successfully!'); window.location.href = 'home.php';</script>";
            exit();
        } else {
            $errors[] = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Sell Scrap | Scrap Collection</title>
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
            <!-- <a href="sell_scrap.php" class="btn btn-primary">Sell Scrap</a> -->
            <a href="past_request.php" class="btn btn-secondary">Past Requests</a>
            <a href="logout.php" class="btn btn-outline">Logout</a>
        </div>
    </div>
</header>

<main class="section container">
    <div class="info-section">
        <h2 class="section-title">Sell Your Scrap</h2>
        <p>
            Fill in the details below and our team will contact you and schedule a pickup.
        </p>

        <?php if (!empty($errors)) : ?>
            <ul class="auth-error-list">
                <?php foreach ($errors as $error) : ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" action="" enctype="multipart/form-data" class="scrap-form">
            <div class="form-group">
                <label for="material">Material Type</label>
                <select name="material" id="material" required>
                    <option value="">Select Material</option>
                    <option value="Metal"   <?php echo $material === 'Metal' ? 'selected' : ''; ?>>Metal</option>
                    <option value="Plastic" <?php echo $material === 'Plastic' ? 'selected' : ''; ?>>Plastic</option>
                    <option value="Paper"   <?php echo $material === 'Paper' ? 'selected' : ''; ?>>Paper</option>
                    <option value="E-Waste" <?php echo $material === 'E-Waste' ? 'selected' : ''; ?>>E-Waste</option>
                </select>
            </div>

            <div class="form-group">
                <label for="weight">Weight (kg)</label>
                <input
                    type="number"
                    name="weight"
                    id="weight"
                    min="0"
                    step="0.1"
                    required
                    value="<?php echo htmlspecialchars($weight); ?>"
                >
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea
                    name="description"
                    id="description"
                    required
                    placeholder="Briefly describe your scrap"
                ><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">Upload Image (optional)</label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>

            <div class="form-group">
                <label for="pick_address">Pickup Address</label>
                <input
                    type="text"
                    name="pick_address"
                    id="pick_address"
                    required
                    placeholder="Enter full pickup address"
                    value="<?php echo htmlspecialchars($pick_address); ?>"
                >
            </div>

            <button type="submit" class="btn btn-primary btn-lg auth-btn">
                Submit Request
            </button>
        </form>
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
