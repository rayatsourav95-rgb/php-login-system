<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Simple Login System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <h1>Welcome, <?php echo $_SESSION['username']; ?>! 🎉</h1>
            <p>You have successfully logged into your account.</p>
            <div class="user-info">
                <h3>Your Profile Information:</h3>
                <p><strong>Username:</strong> <?php echo $_SESSION['username']; ?></p>
                <p><strong>User ID:</strong> <?php echo $_SESSION['user_id']; ?></p>
                <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
            </div>
            <a href="logout.php" class="btn logout-btn">Logout</a>
        </div>
    </div>
</body>
</html>