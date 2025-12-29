<?php
session_start();
include 'db.php';

if (!isset($_POST['id'])) {
    die("Invalid access");
}

$product = [
    'id'    => $_POST['id'],
    'name'  => $_POST['name']  ?? '',
    'price' => $_POST['price'] ?? 0,
    'image' => $_POST['image'] ?? ''
];
?>


<!DOCTYPE html>
<html>
<head>
    <title>Buy Now</title>
    <link rel="stylesheet" href="navbar.css">
    <link rel="stylesheet" href="buy_now.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="buy-container">

    <h2>Order Summary</h2>

    <div class="order-box">
        <div class="order-box">

    <img src="<?php echo $product['image']; ?>" alt="">

    <div class="details">
        <h3><?php echo $product['name']; ?></h3>
        <p>Price: ₹<?php echo $product['price']; ?></p>
        <p>Quantity: 1</p>
        <h4>Total: ₹<?php echo $product['price']; ?></h4>
    </div>

</div>


    <!-- 4️⃣ Pass product ID safely -->
    <form method="post" action="place_order.php" class="order-form">
        <h3>Delivery Details</h3>

        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
        <input type="hidden" name="image" value="<?= $p['image'] ?>">


        <input type="text" name="customer_name" placeholder="Full Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea text input='number'name="address" placeholder="pincode" required></textarea>
        <textarea name="address" placeholder="Near landmark" required></textarea>
        <textarea name="address" placeholder="House Number" required></textarea>

        <button type="submit" class="btn-order">Place Order</button>
    </form>

</div>

</body>
</html>
