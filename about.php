<?php
session_start();
?>
 <!-- Navbar -->
    <?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Khana Khajana</title>
    
    <link rel="stylesheet" href="navbar.css">


</head>
<style>
    body {
    margin: 0;
    font-family: 'Arial', sans-serif;
    line-height: 1.6;
    color: #333;
    background-color: #f9f9f9;
}
a {
    text-decoration: none;
}
.navbar .logo {
    font-size: 1.8rem;
    font-weight: bold;
}  
    /* About Section */
.about-section {
    height: 450px;
    /* Use a direct link to an image file or a local path */
    background-image: url('uploads/about-bg.jpg'); 
    background-size: cover; /* Use 'cover' to ensure the image fills the container without stretching */
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white; /* Ensures your text is readable against a dark background */
  
    /* Optional: Add an overlay to improve text readability on dynamic images */
    background-color: rgba(0, 0, 0, 0.4); 
    background-blend-mode: overlay;
}
.about-section::before {
    position: absolute
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
}
.about-text {
    position: relative;
    max-width: 700px;
}
.about-text h1 {
    font-size: 3rem;
    margin-bottom: 20px;
}
.about-text p {
    font-size: 1.3rem;
}
/* FEATURES CONTAINER (parent) */
.about-features {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 4 boxes in one row */
  gap: 25px;
  margin-top: 40px;
}

/* INDIVIDUAL FEATURE BOX */
.feature-box {
  background: #ffffff;
  padding: 25px 20px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.12);
  text-align: center;
  min-height: 220px; /* keeps all boxes same height */
  display: flex;
  flex-direction: column;
  justify-content: center;
  transition: 0.3s ease;
  border: 1px solid #f1f1f1;
}

/* ICON + TITLE */
.feature-box h3 {
  font-size: 1.4rem;
  color: #e74c3c;
  margin-bottom: 10px;
}

/* TEXT */
.feature-box p {
  font-size: 1rem;
  color: #555;
  line-height: 1.6;
}

/* HOVER EFFECT */
.feature-box:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.2);
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .about-features {
    grid-template-columns: repeat(2, 1fr); /* 2 per row */
  }
}

@media (max-width: 576px) {
  .about-features {
    grid-template-columns: 1fr; /* 1 per row */
  }
}

    </style>

<body>

    <!-- About Section -->
    <section class="about-section">
        <div class="about-text">
            <h1>About <span style="color: #ffffffff;">Khana Khajana</span></h1>
            <p>Discover the joy of food with us – Fresh, Fast, and Flavorful! Our mission is to serve delicious meals that make every moment special.</p>
        
        </div>
        
    </section>
<div class="about-features">
     <div class="feature-box">
         <h3>🍴 Wide Variety</h3>
          <p>Choose from hundreds of dishes across different cuisines, all in one place.</p></div>
         <div class="feature-box"> 
            <h3>⚡ Fast Delivery</h3>
             <p>We ensure your order reaches you quickly and in the best condition.</p> 
            </div> <div class="feature-box"> <h3>💰 Best Deals</h3> 
            <p>Enjoy exclusive discounts and offers every day with Khana Khajana.</p> </div>
             <div class="feature-box"> <h3>❤️ Customer Care</h3> 
             <p>Our support team is here to help you 24/7 with your queries and issues.</p></div>

</body>
</html>
