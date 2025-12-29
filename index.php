
<?php
session_start();

// Handle Add to Cart POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = [
        'id' => $_POST['id'],
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'quantity' => 1
    ];

    $id = $item['id'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$id] = $item;
    }

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My E-Commerce Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">Khana Khajana</div>
            <nav>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="product.php">Products</a></li>
                    <li><a href="deals.php">Deals</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="login.php">login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="hero">
    <div class="hero-slider">
        <div class="slide active">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRWv9zjMcvj9Fl9nAEzQs1ZuAGafeVSvypBCQ&s" alt="Slide 1">
        </div>
        <div class="slide">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSR_fd4_0nSJPDl1qtx8PcxtBfkj0mWqSA9zQ&s" alt="Slide 2">
        </div>
        <div class="slide">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQsdJVrzoMZ4Ihn7OgsLcsrh0OYd2_u3uWa5g&s" alt="Slide 3">
        </div>
    </div>
</section>
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');

    function showNextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }

    setInterval(showNextSlide, 3000); // Change slide every 3 seconds
</script>

    <!-- Featured Products -->
    <section class="products">
        <h2>Todays Special Offers</h2>
        <div class="product-grid">
            <?php
            $products = [
                ["name" => "Burger", "price" => "99.rs/-", "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSIFrBeXQBoyrdEa0yKy8IuJVR6UUTT78slhg&s"],
                ["name" => "Garlic Toast", "price" => "89.rs/-", "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShaZZFRyTZvCf2gzqc8fRoJNvOjxgF1fTxmw&s"],
                ["name" => "French Fries", "price" => "79.rs/-", "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNEi8DtCJvdT49FZEwXVvRqD58scYNLT8OBQ&s"],
                ["name" => "pizza", "price" => "149.rs/-", "image" => "https://media.istockphoto.com/id/1442417585/photo/person-getting-a-piece-of-cheesy-pepperoni-pizza.jpg?s=612x612&w=0&k=20&c=k60TjxKIOIxJpd4F4yLMVjsniB4W1BpEV4Mi_nb4uJU="]
            ];   
            
            foreach ($products as $product) {
                echo "<div class='product'>";
                echo "<img src='{$product['image']}' alt='{$product['name']}'>";
                echo "<h3>{$product['name']}</h3>";
                echo "<p class='price'>{$product['price']}</p>";
                echo "<a href='buy_now.php' class='btn'>Buy Now</a>";
                echo "</div>";
            }
            
            ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 MyStore. All rights reserved.</p>
    </footer>
</body>
</html>
