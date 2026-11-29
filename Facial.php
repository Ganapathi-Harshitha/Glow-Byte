<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Facial - Glow Byte</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #fff8f5;
      color: #333;
    }

    /* Navigation Header */
    header {
      background-color: #ff007f;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      color: white;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header h1 {
      margin: 0;
      font-size: 2rem;
    }

    nav a {
      margin: 0 15px;
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #FFD700;
    }

    /* Services Heading */
    .services-header {
      text-align: center;
      padding: 40px 20px;
      background: linear-gradient(to right, #ff007f, #ff66a3);
      color: white;
    }

    .services-header h2 {
      margin: 0;
      font-size: 2.5rem;
    }

    .services-header p {
      font-size: 1.2rem;
      margin-top: 10px;
    }

    /* Services Section */
    .services {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 25px;
      padding: 50px;
      align-items: stretch;
    }

    @media (max-width: 900px) {
      .services {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 600px) {
      .services {
        grid-template-columns: 1fr;
      }
    }

    .service-card {
      background: white;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0px 6px 20px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      height: 100%;
      text-align: center;
      padding-bottom: 10px;
    }

    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0px 10px 28px rgba(0,0,0,0.15);
    }

    .service-card img {
      width: 100%;
      height: 240px;
      object-fit: cover;
    }

    .service-content h3 {
      color: #ff007f;
      margin: 12px 0;
      font-size: 1.6rem;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    .service-content h3:hover {
      color: #cc0066;
    }

    .service-content p {
      font-size: 1rem;
      color: #555;
      line-height: 1.5;
    }

    .price {
      font-size: 1.2rem;
      font-weight: bold;
      color: black;
      margin-top: 5px;
    }

    .book-btn {
      display: inline-block;
      margin-top: 10px;
      padding: 8px 16px;
      background-color: #ff007f;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .book-btn:hover {
      background-color: #cc0066;
    }

    footer {
      background-color: #ff007f;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 40px;
    }
header{
      position:sticky;
      top:0;
      background:#ff007f;
      padding:15px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      z-index:10;
    }

    .header-left{
      display:flex;
      align-items:center;
      gap:10px;
    }

    .header-left h1{
      color:#fff;
      font-size:24px;
      font-weight:700;
    }

    .portal-text{
      font-size:13px;
      color:rgba(255,255,255,0.9);
    }

    .header-right{
      display:flex;
      align-items:center;
      gap:30px; /* EQUAL SPACING */
    }

    .nav-link{
      color:#fff;
      text-decoration:none;
      font-weight:600;
      display:flex;
      align-items:center;
      gap:6px;
      transition:0.3s;
    }

    .nav-link:hover{
      color:#ffe4ec;
    }

    .logout-btn{
      background:rgba(255,255,255,0.15);
      padding:8px 14px;
      border-radius:8px;
      color:#fff;
      text-decoration:none;
      font-weight:600;
    }


  </style>
</head>
<body>

 <!-- Navigation -->
  <header>
  <div class="header-left">
    <h1>Glow Byte</h1>
    <span class="portal-text">Customer Portal</span>
  </div>

  <div class="header-right">
    <a href="cart.php" class="nav-link">
      🛒 Cart
    </a>

    <a href="customer.php" class="nav-link">
      Dashboard
    </a>

    <a href="Logout.php" class="logout-btn">
      Log Out
    </a>
  </div>
</header>
<!-- PAGE HEADER -->
<div class="services-header">
  <h2>Facials</h2>
  <p>Choose from our wide range of rejuvenating beauty & wellness treatments</p>
</div>

<section class="services">

<!-- Hydrating Facial -->
<div class="service-card">
    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRVhj0rFfkWwGclWQMK6zVxE6RS9hBwLa9sFQ&s" alt="Hydrating Facial">
  <h3>Hydrating Facial</h3>
  <p>Deeply moisturizes your skin, leaving it soft, smooth, and radiant.</p>
  <div class="price">₹1200</div>

  <form action="addCart.php" method="POST">
    <input type="hidden" name="product_name" value="Hydrating Facial">
    <input type="hidden" name="price" value="1200">
    <input type="hidden" name="quantity" value="1">
    <button class="book-btn">Add to Cart 🛒</button>
  </form>
</div>

<!-- Anti-Aging Facial -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Anti-Aging Facial">
  <h3>Anti-Aging Facial</h3>
  <p>Reduces fine lines and wrinkles for youthful, glowing skin.</p>
  <div class="price">₹1800</div>

  <form action="addCart.php" method="POST">
    <input type="hidden" name="product_name" value="Anti-Aging Facial">
    <input type="hidden" name="price" value="1800">
    <input type="hidden" name="quantity" value="1">
    <button class="book-btn">Add to Cart 🛒</button>
  </form>
</div>

<!-- Acne Treatment Facial -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Acne Treatment Facial">
  <h3>Acne Treatment Facial</h3>
  <p>Targets breakouts, unclogs pores, and clears blemishes effectively.</p>
  <div class="price">₹1500</div>

  <form action="addCart.php" method="POST">
    <input type="hidden" name="product_name" value="Acne Treatment Facial">
    <input type="hidden" name="price" value="1500">
    <input type="hidden" name="quantity" value="1">
    <button class="book-btn">Add to Cart 🛒</button>
  </form>
</div>

<!-- Brightening Facial -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Brightening Facial">
  <h3>Brightening Facial</h3>
  <p>Improves skin tone and restores natural glow with Vitamin C boosters.</p>
  <div class="price">₹1700</div>

  <form action="addCart.php" method="POST">
    <input type="hidden" name="product_name" value="Brightening Facial">
    <input type="hidden" name="price" value="1700">
    <input type="hidden" name="quantity" value="1">
    <button class="book-btn">Add to Cart 🛒</button>
  </form>
</div>

<!-- Gold Facial -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Gold Facial">
  <h3>Gold Facial</h3>
  <p>Luxurious gold-based facial that enhances skin elasticity and radiance.</p>
  <div class="price">₹2200</div>

  <form action="addCart.php" method="POST">
    <input type="hidden" name="product_name" value="Gold Facial">
    <input type="hidden" name="price" value="2200">
    <input type="hidden" name="quantity" value="1">
    <button class="book-btn">Add to Cart 🛒</button>
  </form>
</div>

<!-- Fruit Facial -->
<div class="service-card">
    <img src="data:image/jpeg;base64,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" alt="Fruit Facial">
  <h3>Fruit Facial</h3>
  <p>Enriched with natural fruit extracts for fresh, glowing, and nourished skin.</p>
  <div class="price">₹1300</div>

  <form action="addCart.php" method="POST">
    <input type="hidden" name="product_name" value="Fruit Facial">
    <input type="hidden" name="price" value="1300">
    <input type="hidden" name="quantity" value="1">
    <button class="book-btn">Add to Cart 🛒</button>
  </form>
</div>

</section>

<footer>
  © 2025 Glow Byte | All Rights Reserved
</footer>

</body>
</html>
