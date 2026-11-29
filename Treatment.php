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
  <title>Treatments - Glow Byte</title>

  <style>
    /* 🔒 CSS — UNCHANGED */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #fff8f5;
      color: #333;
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
      gap:30px;
    }

    .nav-link{
      color:#fff;
      text-decoration:none;
      font-weight:600;
    }

    .logout-btn{
      background:rgba(255,255,255,0.15);
      padding:8px 14px;
      border-radius:8px;
      color:#fff;
      text-decoration:none;
      font-weight:600;
    }

    .services-header{
      text-align:center;
      padding:40px 20px;
      background:linear-gradient(to right,#ff007f,#ff66a3);
      color:white;
    }

    .services{
      display:grid;
      grid-template-columns:repeat(3,1fr);
      gap:25px;
      padding:50px;
    }

    @media(max-width:900px){
      .services{grid-template-columns:repeat(2,1fr);}
    }

    @media(max-width:600px){
      .services{grid-template-columns:1fr;}
    }

    .service-card{
      background:white;
      border-radius:18px;
      overflow:hidden;
      box-shadow:0 6px 20px rgba(0,0,0,0.08);
      text-align:center;
      padding-bottom:20px;
    }

    .service-card img{
      width:100%;
      height:240px;
      object-fit:cover;
    }

    .service-content h3{
      color:#ff007f;
      margin:12px 0;
      font-size:1.6rem;
      font-weight:bold;
    }

    .service-content p{
      font-size:1rem;
      color:#555;
      line-height:1.5;
      padding:0 10px;
    }

    .price{
      font-size:1.2rem;
      font-weight:bold;
      margin-top:10px;
      color:black;
    }

    .book-btn{
      margin-top:12px;
      padding:10px 18px;
      background:#ff007f;
      color:white;
      border:none;
      border-radius:8px;
      cursor:pointer;
    }

    footer{
      background:#ff007f;
      color:white;
      text-align:center;
      padding:20px;
      margin-top:40px;
    }
  </style>
</head>

<body>

<!-- HEADER -->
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

<!-- PAGE TITLE -->
<div class="services-header">
  <h2>Treatments</h2>
  <p>Specialized skincare & wellness treatments for radiant results</p>
</div>

<!-- SERVICES -->
<section class="services">

<!-- Hydrating Facial -->
<div class="service-card">
    <img src="https://www.ricktroy.com/wp-content/uploads/2022/10/lllt-photobiomodulation-therapy-1024x577.png">
  <div class="service-content">
    <h3>Hydrating Facial</h3>
    <p>Deep hydration treatment to nourish and refresh your skin.</p>
    <p class="price">₹1500</p>
    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Hydrating Facial">
      <input type="hidden" name="price" value="1500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart</button>
    </form>
  </div>
</div>

<!-- Laser Therapy -->
<div class="service-card">
    <img src="https://oakwood.physio/wp-content/uploads/2020/05/HIL2.jpg">
  <div class="service-content">
    <h3>Laser Therapy</h3>
    <p>Advanced laser treatment for skin rejuvenation & clarity.</p>
    <p class="price">₹3000</p>
    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Laser Therapy">
      <input type="hidden" name="price" value="3000">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart</button>
    </form>
  </div>
</div>

<!-- Chemical Peel -->
<div class="service-card">
    <img src="https://www.mirrormirrorhouston.com/wp-content/uploads/2021/03/patient-10795-chemical-peels-before-after-1536x1010.jpg">
  <div class="service-content">
    <h3>Chemical Peel</h3>
    <p>Exfoliation treatment to remove dead cells & improve skin tone.</p>
    <p class="price">₹2000</p>
    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Chemical Peel">
      <input type="hidden" name="price" value="2000">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart</button>
    </form>
  </div>
</div>

<!-- Microdermabrasion -->
<div class="service-card">
    <img src="https://www.shutterstock.com/image-photo/microdermabrasion-beauty-treatment-young-woman-260nw-1183300285.jpg">
  <div class="service-content">
    <h3>Microdermabrasion</h3>
    <p>Gentle skin resurfacing for a youthful, smooth complexion.</p>
    <p class="price">₹2500</p>
    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Microdermabrasion">
      <input type="hidden" name="price" value="2500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart</button>
    </form>
  </div>
</div>

<!-- Skin Brightening -->
<div class="service-card">
  <img src="https://miro.medium.com/v2/resize:fit:1200/1*_E7raWlFeMkNEED_7nZlBw.jpeg">
  <div class="service-content">
    <h3>Skin Brightening</h3>
    <p>Glow-enhancing therapy for even skin tone and radiance.</p>
    <p class="price">₹1800</p>
    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Skin Brightening">
      <input type="hidden" name="price" value="1800">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart</button>
    </form>
  </div>
</div>

<!-- Anti-Ageing Therapy -->
<div class="service-card">
  <img src="https://getheally.com/patients/news/wp-content/uploads/2024/10/nad_anti_aging_therapy.jpg">
  <div class="service-content">
    <h3>Anti-Ageing Therapy</h3>
    <p>Reduce wrinkles & fine lines with advanced rejuvenation treatments.</p>
    <p class="price">₹3500</p>
    <form action="addCart.php" method="POST">
      <input type="hidden" name="product_name" value="Anti-Ageing Therapy">
      <input type="hidden" name="price" value="3500">
      <input type="hidden" name="quantity" value="1">
      <button class="book-btn">Add to Cart</button>
    </form>
  </div>
</div>

</section>

<footer>
  © 2025 Glow Byte | All Rights Reserved
</footer>

</body>
</html>
