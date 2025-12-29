<?php 
session_start(); 
include 'navbar.php'; 
?>
<link rel="stylesheet" href="navbar.css">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fafafa;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 30px auto;
            background: white;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #f4a261;
            color: white;
        }
        .total {
            font-weight: bold;
        }
        .empty {
            text-align: center;
            margin-top: 40px;
            color: #555;
        }
        .links {
            text-align: center;
            margin-top: 20px;
        }
        .links a {
            text-decoration: none;
            color: white;
            background: #2a9d8f;
            padding: 10px 20px;
            border-radius: 6px;
            margin: 5px;
            display: inline-block;
        }
        .links a:hover {
            background: #21867a;
        }
    </style>

</head>
<body>

<h2>🛒 Your Shopping Cart</h2>


<?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>

<table>
    <tr>
        <th>Product</th>
        <th>Price (₹)</th>
        <th>Quantity</th>
        <th>Total (₹)</th>
        
    </tr>

    <?php 
    $grand_total = 0;
    foreach ($_SESSION['cart'] as $item):
        $total = $item['price'] * $item['quantity'];
        $grand_total += $total;
    ?>
    <tr>
        <td><?= htmlspecialchars($item['name']); ?></td>
        <td><?= $item['price']; ?></td>
        <td><?= $item['quantity']; ?></td>
        <td><?= $total; ?></td>
    </tr>
    <?php endforeach; ?>

    <tr class="total">
        <td colspan="3">Grand Total</td>
        <td>₹<?= $grand_total; ?></td>
    </tr>
</table>

<?php else: ?>
    <p class="empty">Your cart is empty.</p>
<?php endif; ?>
 