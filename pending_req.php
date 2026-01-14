<?php
session_start();
include 'config.php';

if (!isset($_SESSION["admin_logged_in"])) {
    header("Location: admin_login.php");
    exit();
}

$query = "SELECT r.*, u.name AS user_name, u.phone_plain AS user_phone 
          FROM scrap_req r 
          JOIN users u ON r.user_id = u.user_id 
          WHERE r.status_id = 1 
          ORDER BY r.request_date DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Requests | Admin</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f4f4f4;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .page-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 15px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 28px;
            color: #2e7d32;
            margin-bottom: 20px;
        }

        .back-btn {
            background: #ddd;
            padding: 8px 15px;
            border-radius: 6px;
            color: #333;
            font-weight: bold;
            text-decoration: none;
        }

        .back-btn:hover {
            background: #ccc;
        }

        .request-card {
            background: white;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 22px;
        }

        .req-flex {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .req-img {
            width: 110px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
        }

        .req-details p {
            margin: 6px 0;
            color: #444;
        }

        .req-details strong {
            color: #222;
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }

        .btn-approve {
            background: #2e7d32;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 15px;
        }
        .btn-approve:hover {
            background: #1b5e20;
        }

        .btn-reject {
            background: #c62828;
            padding: 10px 18px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 15px;
        }
        .btn-reject:hover {
            background: #8e0000;
        }
    </style>
</head>
<body>

<div class="page-container">

    <div class="page-header">
        <h2 class="page-title">Pending Requests</h2>
        <a href="dashboard.php" class="back-btn">← Dashboard</a>
    </div>

    <?php 
    if ($result->num_rows === 0) {
        echo "<p>No pending requests found.</p>";
    }

    while ($row = $result->fetch_assoc()) { ?>

        <div class="request-card">

            <div class="req-flex">
                <img src="<?php echo $row['image_path']; ?>" class="req-img" alt="Scrap Image">

                <div class="req-details">
                    <p><strong>Material:</strong> <?php echo $row['material']; ?></p>
                    <p><strong>Weight:</strong> <?php echo $row['weight']; ?> kg</p>
                    <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
                    <p><strong>Pickup Address:</strong> <?php echo $row['pick_address']; ?></p>
                    <p><strong>User:</strong> <?php echo $row['user_name']; ?> (<?php echo $row['user_phone']; ?>)</p>
                    <p><strong>Request Date:</strong> <?php echo $row['request_date']; ?></p>
                </div>
            </div>

            <div class="action-buttons">
                <form method="post" action="approve_request.php">
                    <input type="hidden" name="req_id" value="<?php echo $row['req_id']; ?>">
                    <button type="submit" class="btn-approve">Approve</button>
                </form>

                <form method="post" action="reject_request.php">
                    <input type="hidden" name="req_id" value="<?php echo $row['req_id']; ?>">
                    <button type="submit" class="btn-reject">Reject</button>
                </form>
            </div>

        </div>

    <?php } ?>

</div>

</body>
</html>
