<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id    = $_POST['id'];
$name  = $_POST['name'];
$price = $_POST['price'];

$found = false;

foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $id) {
        $item['quantity']++;   // ✅ FIXED
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['cart'][] = [
        "id" => $id,
        "name" => $name,
        "price" => $price,
        "quantity" => 1        // ✅ FIXED
    ];
}

header("Location: cart.php");
exit;
