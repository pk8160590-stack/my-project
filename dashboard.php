<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="login_signup.css">
</head>
<body>
<div class="dashboard">
    <div class="header">
        <img src="<?php echo $_SESSION['profile_image']; ?>" alt="Profile" class="profile-img">
        <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>
</body>
</html>
