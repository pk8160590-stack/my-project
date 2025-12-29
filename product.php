<?php
include 'navbar.php';
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Menu</title>
    <link rel="stylesheet" href="product.css">
    <link rel="stylesheet" href="navbar.css">
    
</head>
<body>

<header>
    <h1>Welcome to Our Restaurant</h1>
    <p>Explore our delicious menu!</p>
</header>

<div class="product-container">

<?php
$products = [
    ['id'=>1,'name'=>'Cheese Burger','description'=>'Juicy beef patty with cheese, lettuce, and tomato.','price'=>149,'image'=>'https://upload.wikimedia.org/wikipedia/commons/0/0b/RedDot_Burger.jpg'],
    ['id'=>2,'name'=>'Veg Pizza','description'=>'Loaded with fresh vegetables and mozzarella cheese.','price'=>199,'image'=>'https://upload.wikimedia.org/wikipedia/commons/d/d3/Supreme_pizza.jpg'],
    ['id'=>3,'name'=>'Chicken Biryani','description'=>'Fragrant rice with spicy marinated chicken.','price'=>250,'image'=>'https://ministryofcurry.com/wp-content/uploads/2024/06/chicken-biryani-5.jpg'],
    ['id'=>4,'name'=>'Steamed Momos','description'=>'Delicious dumplings served with spicy chutney.','price'=>99,'image'=>'https://www.thespruceeats.com/thmb/UnVh_-znw7ikMUciZIx5sNqBtTU%3D/1500x0/filters%3Ano_upscale%28%29%3Amax_bytes%28150000%29%3Astrip_icc%28%29/steamed-momos-wontons-1957616-hero-01-1c59e22bad0347daa8f0dfe12894bc3c.jpg'],
    ['id'=>5,'name'=>'Veggie Burger','description'=>'Grilled veggie patty with lettuce and creamy mayo.','price'=>150,'image'=>'https://thenaturalnurturer.com/wp-content/uploads/2024/01/Black-Bean-Burgers-33-500x500.jpg'],
    ['id'=>6,'name'=>'Paneer Tikka Pizza','description'=>'Tandoori paneer with capsicum & paprika.','price'=>299,'image'=>'https://i0.wp.com/curryandvanilla.com/wp-content/uploads/2020/06/paneer-tikka-pizza-3b-1.jpg'],
    ['id'=>7,'name'=>'Aloo Biryani','description'=>'Delicious biryani with spicy masala aloo.','price'=>160,'image'=>'https://www.vegrecipesofindia.com/wp-content/uploads/2017/01/dum-aloo-biryani-recipe-1-500x500.jpg'],
    ['id'=>8,'name'=>'Fried Momos','description'=>'Crispy momos served with chutney.','price'=>120,'image'=>'https://www.ohmyveg.co.uk/wp-content/uploads/2025/01/Fried-Momos.jpg'],
];

 foreach ($products as $p) { 
?>
<div class="product-card">
    <img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>">
    <h3><?= $p['name'] ?></h3>
    <p><?= $p['description'] ?></p>
    <p class="price">₹<?= $p['price'] ?></p>

    <!-- ADD TO CART -->
    <form action="add_to_cart.php" method="POST">
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <input type="hidden" name="name" value="<?= $p['name'] ?>">
        <input type="hidden" name="price" value="<?= $p['price'] ?>">
        <button type="submit" class="btn add">Add to Cart</button>
    </form>

    <!-- BUY NOW -->
    <form action="buy_now.php" method="POST">
    <input type="hidden" name="id" value="<?= $p['id'] ?>">
    <input type="hidden" name="name" value="<?= $p['name'] ?>">
    <input type="hidden" name="price" value="<?= $p['price'] ?>">
    <input type="hidden" name="image" value="<?= $p['image'] ?>">
    <button type="submit" class="btn buy">Buy Now</button>
</form>

</div>
<?php } ?>
