<?php
session_start();
include 'config.php';


if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}


$query = "SELECT r.*, u.name AS user_name, u.phone AS user_phone, u.user_id, r.req_id FROM scrap_req r JOIN users u ON r.user_id = u.user_id WHERE r.status_id = 4";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Picked Requests</title>
    <style>
        .back-button {
    position: absolute;
    top: 15px;
    left: 15px;
    background-color: #f0f0f0;
    padding: 8px 14px;
    text-decoration: none;
    color: #333;
    border-radius: 5px;
    font-weight: bold;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.back-button:hover {
    background-color: #ddd;
}

        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; }
        .container { max-width: 900px; margin: auto; padding: 20px; }
        .card { background: white; padding: 15px; margin: 15px 0; border-radius: 10px; box-shadow: 2px 2px 10px rgba(0,0,0,0.1); text-align: left; }
        .card img { max-width: 100px; height: auto; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Picked Scrap Requests</h2>
        <a href="dashboard.php" class="back-button">← Back</a>
        <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($row['image_path']); ?>"  alt="Scrap Image">
                <p><strong>Request ID:</strong> <?php echo $row['req_id']; ?></p>
                <p><strong>User ID:</strong> <?php echo $row['user_id']; ?></p>
                <p><strong>Material:</strong> <?php echo $row['material']; ?></p>
                <p><strong>Weight:</strong> <?php echo $row['weight']; ?> kg</p>
                <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
                <p><strong>Pickup Address:</strong> <?php echo $row['pick_address']; ?></p>
                <p><strong>Request Date:</strong> <?php echo $row['request_date']; ?></p>
                <p><strong>Approved Date:</strong> <?php echo $row['approved_date'] ? $row['approved_date'] : "-"; ?></p>
                <p><strong>Picked Date:</strong> <?php echo $row['picked_date'] ? $row['picked_date'] : "-"; ?></p>
                <p><strong>User:</strong> <?php echo $row['user_name']; ?> (<?php echo $row['user_phone']; ?>)</p>
            </div>
        <?php } ?>
    </div>
</body>
</html>