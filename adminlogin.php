<?php
session_start();
include 'config.php';

// If already logged in as admin, go to dashboard
if (isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"] === true) {
    header("Location: dashboard.php");
    exit();
}

$errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $query = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        // NOTE: currently checking plain password. 
        // If you later hash it, replace with password_verify().
        if ($password === $admin['password']) {
            $_SESSION["admin_logged_in"] = true;
            $_SESSION["admin_id"] = $admin["admin_id"];
            header("Location: dashboard.php");
            exit();
        } else {
            $errorMsg = "Invalid username or password!";
        }
    } else {
        $errorMsg = "Invalid username or password!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Scrap Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <div class="container auth-container">
        <div class="auth-card">
            <h2 class="auth-title">Admin Login</h2>

            <?php if (!empty($errorMsg)) : ?>
                <p class="auth-error"><?php echo htmlspecialchars($errorMsg); ?></p>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        required
                        placeholder="Enter admin username"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Enter admin password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-lg auth-btn">
                    Login
                </button>

                <p class="auth-bottom-text">
                    Go back to <a href="login.php">User Login</a> or <a href="index.php">Home</a>.
                </p>
            </form>
        </div>
    </div>
</main>

</body>
</html>
