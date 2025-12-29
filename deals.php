<?php include 'navbar.php'; ?>
<link rel="stylesheet" href="navbar.css">

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Deals Page</title>
  <link rel="stylesheet" href="deals.css">
</head>
<body>

  <header class="header">
    <h1>🔥 Today's Hot Deals 🔥</h1>
  </header>

  <section class="deals-section">
    <div class="deals-grid">

      <!-- Deal 1 -->
      <div class="deal-card">
        <img src="burger.jpg" alt="Cheese Burger">
        <div class="deal-content">
          <h3>Cheese Burger</h3>
          <p><span class="price">₹99</span><span class="old-price">₹149</span></p>

          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="id" value="1">
            <input type="hidden" name="name" value="Cheese Burger">
            <input type="hidden" name="price" value="99">
            <input type="hidden" name="image" value="burger.jpg">
            <button type="submit" class="btn">Add to Cart</button>
          </form>

        </div>
      </div>

      <!-- Deal 2 -->
      <div class="deal-card">
        <img src="pizza.jpg" alt="Veg Pizza">
        <div class="deal-content">
          <h3>Veg Pizza</h3>
          <p><span class="price">₹149</span><span class="old-price">₹199</span></p>

          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="id" value="2">
            <input type="hidden" name="name" value="Veg Pizza">
            <input type="hidden" name="price" value="149">
            <input type="hidden" name="image" value="pizza.jpg">
            <button type="submit" class="btn">Add to Cart</button>
          </form>

        </div>
      </div>

      <!-- Deal 3 -->
      <div class="deal-card">
        <img src="biryani.jpg" alt="Chicken Biryani">
        <div class="deal-content">
          <h3>Chicken Biryani</h3>
          <p><span class="price">₹199</span><span class="old-price">₹250</span></p>

          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="id" value="3">
            <input type="hidden" name="name" value="Chicken Biryani">
            <input type="hidden" name="price" value="199">
            <input type="hidden" name="image" value="biryani.jpg">
            <button type="submit" class="btn">Add to Cart</button>
          </form>

        </div>
      </div>

      <!-- Deal 4 -->
      <div class="deal-card">
        <img src="momos.jpg" alt="Chilli Momos">
        <div class="deal-content">
          <h3>Chilli Momos</h3>
          <p><span class="price">₹40</span><span class="old-price">₹60</span></p>

          <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="id" value="4">
            <input type="hidden" name="name" value="Chilli Momos">
            <input type="hidden" name="price" value="40">
            <input type="hidden" name="image" value="momos.jpg">
            <button type="submit" class="btn">Add to Cart</button>
          </form>

        </div>
      </div>

    </div>
  </section>

</body>
</html>
