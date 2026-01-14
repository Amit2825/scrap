<?php
session_start();
include 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT user_id, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                header("Location: home.php");
                exit();
            } else {
                $errorMsg = "Incorrect password.";
            }
        } else {
            $errorMsg = "Email not registered.";
        }

        $stmt->close();
    } else {
        $errorMsg = "Please enter both email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login | Scrap Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <div class="container auth-container">
        <div class="auth-card">
            <h2 class="auth-title">Login</h2>

            <?php if (!empty($errorMsg)) : ?>
                <p class="auth-error"><?php echo htmlspecialchars($errorMsg); ?></p>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="Enter your email"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Enter your password"
                        >
                        <span class="toggle-password" onclick="togglePassword()">👁️</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg auth-btn">
                    Login
                </button>

                <p class="auth-bottom-text">
                    Don’t have an account?
                    <a href="signup.php">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</main>

<script>
    function togglePassword() {
        const passInput = document.getElementById("password");
        passInput.type = passInput.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
