<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'db.php';

/* DEFAULT VALUES */
$initial = "G";

if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT name FROM users WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && !empty($user['name'])) {
            $initial = strtoupper($user['name'][0]);
        }
    }
}
?>

<nav class="navbar">
    <div class="logo">
        <a href="index.php">Khana Khajana</a>
    </div>

    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="product.php">Product</a></li>
        <li><a href="deals.php">Deals</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="cart.php">Cart</a></li>

        <?php if (isset($_SESSION['user_id'])): ?>
           <li class="profile-menu">
    <div class="profile-initial" id="profileBtn">
        <?= htmlspecialchars($initial); ?>
    </div>

    <ul class="dropdown" id="profileDropdown">
        <li><a href="profile.php">My Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</li>

        <?php else: ?>
            <li><a href="login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>
