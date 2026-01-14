<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Scrap Collection</title>

    <!-- THIS IS WHERE CSS IS LINKED -->
    <link rel="stylesheet" href="style.css">

</head>

<body>

<main class="auth-page">
    <div class="container auth-container">
        <div class="auth-card" style="max-width: 780px;">

            <h2 class="auth-title" style="margin-bottom: 1rem;">Welcome, Admin</h2>
            <p class="dashboard-subtext">Manage system requests and oversee operations.</p>

            <div class="dashboard-buttons-horizontal">

                <a href="pending_req.php" class="btn btn-primary dashboard-btn">Pending</a>
                <a href="approved.php" class="btn btn-secondary dashboard-btn">Approved</a>
                <a href="rejected.php" class="btn btn-danger dashboard-btn">Rejected</a>
                <a href="picked.php" class="btn btn-primary dashboard-btn">Picked</a>
                <a href="logout.php" class="btn btn-outline dashboard-btn">Logout</a>

            </div>

        </div>
    </div>
</main>

</body>
</html>
