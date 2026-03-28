<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
  <section id = "header">
    <a href="#"><image src="./image/logo.jpeg" class="logo"  width="125px"alt=""></image></a>
    <div>
        <ul id="navbar">
            <li><a class="active" href="home.html">Home</a></li>
            <li><a href="shop.html">Shop</a></li>
            <li><a href="blog.html">Blog</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.html">contact</a></li>
            <a href="cart.php?id=1">
    <i class="fas fa-shopping-cart cart-icon"></i>
</a>
        </ul>
    </div>
  </section>
 <?php
session_start();
include("connection/connection.php"); // Make sure this connects to your ecommerce database
include("header.php");
?>

<section id="hero">
    <h4>Fast Delivery & Secure Payments</h4>
    <h2>Quality Products. Great Prices.</h2>
    <h1>Shop Smarter, Live Better </h1>
    <p><b>Shop easy and fast with trusted products.</b></p>
    <button>Explore Now </button>
</section>

<section id="product1" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer collection Modern Design</p>
    <div class="pro-container">
        <?php
        // Fetch products from database
        $result = $conn->query("SELECT * FROM products");
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
        ?>
        <div class="pro">
            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <div class="des">
                <span><?php echo $row['brand']; ?></span>
                <h5><?php echo $row['name']; ?></h5>
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>$<?php echo number_format($row['price'], 2); ?></h4>
            </div>
            <a href="cart.php?id=<?php echo $row['id']; ?>" title="Add to Cart">
                <i class="fas fa-shopping-cart cart-icon"></i>
            </a>
        </div>
        <?php
            }
        } else {
            echo "<p>No products found.</p>";
        }
        ?>
    </div>
</section>

<?php include("footer.php"); ?>