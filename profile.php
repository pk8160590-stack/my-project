<?php
session_start();
include 'db.php'; // must define $conn

if (!isset($_SESSION['user_id'])) {
    echo "You are not logged in.";
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT name, profile_pic FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $profile_pic);

if ($stmt->fetch()) {
    $name = $name ?? 'Guest';
    $profile_pic = $profile_pic ?: 'uploads/profile.png';
} else {
    $name = 'Guest';
    $profile_pic = 'uploads/profile.png';
}

$stmt->close();
?>
