<?php
include 'config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || strlen($name) < 3) {
        $errors[] = 'Name must be at least 3 characters long.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
        $errors[] = 'Phone number must be 10 digits.';
    }
    if (empty($address)) {
        $errors[] = 'Address cannot be empty.';
    }

    if (empty($errors)) {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, password, phone, phone_plain, user_address) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssssss', $name, $email, $password_hash, $phone, $phone, $address);

        if ($stmt->execute()) {
            echo "<script>alert('Signup successful! Redirecting to login.'); window.location.href = 'login.php';</script>";
            exit();
        } else {
            $errors[] = 'Error: ' . $stmt->error;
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
    <title>Signup | Scrap Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <div class="container auth-container">
        <div class="auth-card">
            <h2 class="auth-title">Signup</h2>

            <?php if (!empty($errors)) : ?>
                <ul class="auth-error-list">
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        required
                        placeholder="Enter your name"
                        value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="Enter your email"
                        value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        placeholder="Create a password (min 6 characters)"
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        required
                        placeholder="10-digit phone number"
                        value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        required
                        placeholder="Your full address"
                        value="<?php echo isset($address) ? htmlspecialchars($address) : ''; ?>"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-lg auth-btn">
                    Signup
                </button>

                <p class="auth-bottom-text">
                    Already have an account?
                    <a href="login.php">Login</a>
                </p>
            </form>
        </div>
    </div>
</main>

</body>
</html>
