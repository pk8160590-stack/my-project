<?php
session_start();
include 'db.php';

/* 1️⃣ Validate POST data */
if (
    !isset($_POST['product_id']) ||
    !isset($_POST['customer_name']) ||
    !isset($_POST['phone']) ||
    !isset($_POST['address'])
) {
    die("Invalid order request");
}

$product_id = (int) $_POST['product_id'];
$customer   = trim($_POST['customer_name']);
$phone      = trim($_POST['phone']);
$address    = trim($_POST['address']);

/* 2️⃣ Fetch product again (SECURITY) */
$stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found");
}

/* 3️⃣ Insert order */
$stmt = $conn->prepare(
    "INSERT INTO orders (product_id, product_name, price, customer_name, phone, address)
     VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "isdsss",
    $product_id,
    $product['name'],
    $product['price'],
    $customer,
    $phone,
    $address
);

if ($stmt->execute()) {
    header("Location: order_success.php");
    exit();
} else {
    echo "Order failed. Please try again.";
}
?>
