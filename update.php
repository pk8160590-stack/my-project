<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];
$email = $_POST['email'];

$profile_pic = null;
if (!empty($_FILES['profile_pic']['name'])) {
    $file_name = $_FILES['profile_pic']['name'];
    $file_tmp = $_FILES['profile_pic']['tmp_name'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

    if (in_array($file_ext, $allowed_ext)) {
        if (!is_dir("uploads")) mkdir("uploads");
        $new_file_name = "profile_" . $user_id . "." . $file_ext;
        $upload_path = "uploads/" . $new_file_name;
        move_uploaded_file($file_tmp, $upload_path);
        $profile_pic = $new_file_name;
    }
}

if ($profile_pic) {
    $stmt = $conn->prepare("UPDATE users SET name=?, email=?, profile_pic=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $profile_pic, $user_id);
} else {
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $user_id);
}

if ($stmt->execute()) {
    header("Location: profile.php");
} else {
    echo "Update failed!";
}
?>
