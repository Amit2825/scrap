<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT name, email, phone, user_address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e3ffe7, #d9f0ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .profile-container {
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.8s ease;
        }

        h2 {
            text-align: center;
            color: #4CAF50;
            margin-bottom: 25px;
        }

        .profile-info label {
            font-weight: bold;
            color: #333;
            display: block;
            margin-top: 15px;
        }

        .profile-info span {
            display: block;
            margin-top: 4px;
            color: #555;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logout-btn {
            margin-top: 30px;
            display: block;
            width: 100%;
            padding: 12px;
            background: #f44336;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: #d32f2f;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Welcome, <?= htmlspecialchars($user['name']) ?> 👋</h2>
    <div class="profile-info">
        <label>Email:</label>
        <span><?= htmlspecialchars($user['email']) ?></span>

        <label>Phone:</label>
        <span><?= htmlspecialchars($user['phone']) ?></span>

        <label>Address:</label>
        <span><?= htmlspecialchars($user['user_address']) ?></span>
    </div>

    <a class="logout-btn" href="logout.php">Logout</a>
</div>

</body>
</html>
