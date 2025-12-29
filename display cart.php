<?php
session_start();

$products = [
    'burger' => ['name' => 'Cheese Burger', 'price' => 149],
    'pizza' => ['name' => 'Veg Pizza', 'price' => 199],
    'momos' => ['name' => 'Chilli Momos', 'price' => 129]
];

if (isset($_GET['add'])) {
    $productKey = $_GET['add'];
    if (isset($products[$productKey])) {
        // Initialize cart if not set
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // If already in cart, increase quantity
        if (isset($_SESSION['cart'][$productKey])) {
            $_SESSION['cart'][$productKey]['quantity'] += 1;
        } else {
            $_SESSION['cart'][$productKey] = [
                'name' => $products[$productKey]['name'],
                'price' => $products[$productKey]['price'],
                'quantity' => 1
            ];
        }
    }
    header('Location: cart.php');
    exit();
}
?>

<h2>Menu</h2>
<ul>
    <?php foreach ($products as $key => $item): ?>
        <li>
            <?= $item['name'] ?> - ₹<?= $item['price'] ?>
            <a href="?add=<?= $key ?>">Add to Cart</a>
        </li>
    <?php endforeach; ?>
</ul>
<a href="cart.php">Go to Cart</a>
