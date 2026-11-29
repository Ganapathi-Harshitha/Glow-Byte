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
  <title>Henna Art - Glow Byte</title>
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
  <h2>Bridal Packages</h2>
  <p>Choose from our exclusive bridal makeover and pre-bridal beauty packages</p>
</div>

<!-- SERVICES -->
<section class="services">

<!-- Makeup Trial -->
<div class="service-card">
    <img src="https://wulanmua.com/wp-content/uploads/2023/10/bridal-makeup-trial-timing-1024x656.jpg" alt="Makeup Trial">
  <div class="service-content">
    <h3>Makeup Trial</h3>
    <p>Trial session to finalize your bridal look before the big day.</p>
    <p class="price">₹2500</p>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Makeup Trial">
      <input type="hidden" name="price" value="2500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- Engagement Makeup -->
<div class="service-card">
    <img src="https://www.mbmmakeupstudio.com/wp-content/uploads/2023/07/5a057304e82caf2ea34488aa861cb254-pre-wedding-beauty-tips.jpg" alt="Engagement Makeup">
  <div class="service-content">
    <h3>Engagement Makeup</h3>
    <p>Glamorous look for your engagement or ring ceremony.</p>
    <p class="price">₹7000</p>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Engagement Makeup">
      <input type="hidden" name="price" value="7000">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- Bridal Makeup -->
<div class="service-card">
    <img src="https://i.pinimg.com/originals/f2/0a/33/f20a33de038e387e9dea863b773b1555.jpg" alt="Bridal Makeup">
  <div class="service-content">
    <h3>Bridal Makeup</h3>
    <p>Flawless long-lasting makeup to make you shine on your wedding day.</p>
    <p class="price">₹10000</p>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Bridal Makeup">
      <input type="hidden" name="price" value="10000">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- Reception Makeup -->
<div class="service-card">
    <img src="https://i.pinimg.com/originals/58/74/00/587400680811b2e09a1df0c177695df9.jpg" alt="Reception Makeup">
  <div class="service-content">
    <h3>Reception Makeup</h3>
    <p>Elegant evening look to celebrate your big day in style.</p>
    <p class="price">₹8000</p>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Reception Makeup">
      <input type="hidden" name="price" value="8000">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- Party Makeup -->
<div class="service-card">
    <img src="http://2.bp.blogspot.com/-mDDIVtvbWLU/Vp8xqZnl2RI/AAAAAAAAZRs/RuvLq_eTrPk/s1600/Latest-Party-Makeup-Picture-Collection-2016-6.jpg" alt="Party Makeup">
  <div class="service-content">
    <h3>Party Makeup</h3>
    <p>Stunning party-ready look for pre-wedding events and functions.</p>
    <p class="price">₹5000</p>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Party Makeup">
      <input type="hidden" name="price" value="5000">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

<!-- Hair Styling -->
<div class="service-card">
    <img src="https://thechhavi.in/wp-content/uploads/2023/01/Untitled-design-62.jpg" alt="Hair Styling">
  <div class="service-content">
    <h3>Hair Styling</h3>
    <p>Elegant bridal hairstyles that perfectly complement your outfit.</p>
    <p class="price">₹3500</p>

    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Hair Styling">
      <input type="hidden" name="price" value="3500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart 🛒</button>
    </form>
  </div>
</div>

</section>

<footer>
  © 2025 Glow Byte | Bridal Makeup | All Rights Reserved
</footer>

</body>
</html>
