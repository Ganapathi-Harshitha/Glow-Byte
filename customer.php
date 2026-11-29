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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customer Dashboard - Glow Byte</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

  <style>
    *{margin:0;padding:0;box-sizing:border-box}

    body{
      font-family:'Poppins',sans-serif;
      color:#333;
      overflow-x:hidden;
    }

    /* ---------- SINGLE BACKGROUND ---------- */
    .bg-single{
      position:fixed;
      inset:0;
      background:
        linear-gradient(rgba(255,255,255,0.25), rgba(255,255,255,0.25)),
        url('14.jpeg') center/cover no-repeat;
      z-index:-1;
    }

    /* ---------- HEADER ---------- */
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

    .header-left{display:flex;align-items:center;gap:10px}
    .header-left h1{color:#fff;font-size:24px;font-weight:700}
    .portal-text{font-size:13px;color:rgba(255,255,255,0.9)}
    .header-right{display:flex;align-items:center;gap:30px}

    .nav-link{
      color:#fff;
      text-decoration:none;
      font-weight:600;
      display:flex;
      align-items:center;
      gap:6px;
      transition:.3s;
    }
    .nav-link:hover{color:#ffe4ec}

    .logout-btn{
      background:rgba(255,255,255,0.15);
      padding:8px 14px;
      border-radius:8px;
      color:#fff;
      text-decoration:none;
      font-weight:600;
    }

    /* ---------- HERO ---------- */
    .hero{
      padding:40px 50px;
      background:rgba(255,255,255,0.85);
      backdrop-filter:blur(4px);
      display:flex;
      justify-content:space-between;
      align-items:center;
      border-radius:0 0 12px 12px;
    }

    .hero h2{font-size:40px;font-weight:800}

    /* ---------- MAIN ---------- */
    .container{max-width:1200px;margin:30px auto;padding:0 20px}

    .grid{
      display:grid;
      grid-template-columns:repeat(4,1fr);
      gap:25px;
      margin-top:20px;
    }

    @media(max-width:1000px){.grid{grid-template-columns:repeat(3,1fr)}}
    @media(max-width:720px){.grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:480px){.grid{grid-template-columns:1fr}}

    .card{
      background:rgba(255,255,255,0.92);
      border-radius:16px;
      padding:25px;
      height:190px;
      display:flex;
      flex-direction:column;
      justify-content:center;
      text-decoration:none;
      color:inherit;
      box-shadow:0 10px 28px rgba(0,0,0,0.1);
      transition:.3s;
      position:relative;
      overflow:hidden;
    }

    .card:hover{
      transform:translateY(-8px);
      box-shadow:0 16px 38px rgba(0,0,0,0.15);
    }

    /* ---------- ICON ANIMATION ---------- */
    .icon{
      width:52px;
      height:52px;
      background:rgba(255,0,127,0.08);
      display:flex;
      align-items:center;
      justify-content:center;
      border-radius:12px;
      color:#ff007f;
      font-weight:800;
      margin-bottom:12px;
      font-size:18px;
      animation:float 4s ease-in-out infinite;
      transition:.3s;
    }

    .card:hover .icon{
      transform:scale(1.15) rotate(6deg);
      background:#ff007f;
      color:white;
      animation-play-state:paused;
    }

    @keyframes float{
      0%{transform:translateY(0)}
      50%{transform:translateY(-6px)}
      100%{transform:translateY(0)}
    }

    .card h3{font-size:18px;font-weight:700}
    .card p{font-size:13px;color:#666}

    /* ---------- FOOTER ---------- */
    footer{
      background:#0b0b0b;
      color:white;
      text-align:center;
      padding:22px;
      margin-top:40px;
    }
  </style>
</head>

<body>

<div class="bg-single"></div>

<header>
  <div class="header-left">
    <h1>Glow Byte</h1>
    <span class="portal-text">Customer Portal</span>
  </div>
  <div class="header-right">
    <a href="cart.php" class="nav-link">🛒 Cart</a>
    <a href="customer.php" class="nav-link">Dashboard</a>
    <a href="Logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<div class="hero">
  <div>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h2>
    <p style="color:#555;">Glad to see you — pick a feature to get started.</p>
  </div>
  <div style="text-align:right;">
    <p style="color:#ff007f;font-weight:700;">Account • Premium</p>
    <p style="font-size:13px;color:#777;">Member since 2024</p>
  </div>
</div>

<main class="container">
  <section class="grid">

    <a class="card" href="Cserviespage.html"><div class="icon">S</div><h3>Services</h3><p>Book & manage services</p></a>
    <a class="card" href="product.php"><div class="icon">P</div><h3>Products</h3><p>Browse beauty items</p></a>
    <a class="card" href="index.php"><div class="icon">VA</div><h3>Beauty Avatar</h3><p>Virtual makeover</p></a>
    <a class="card" href="aichat.html"><div class="icon">AI</div><h3>AI Chat</h3><p>Talk to our assistant</p></a>
    <a class="card" href="RoutineBuilder.html"><div class="icon">R</div><h3>Routine Builder</h3><p>Smart beauty routine</p></a>
    <a class="card" href="beauty_box.php"><div class="icon">B</div><h3>Beauty Box</h3><p>Customize box</p></a>
    <a class="card" href="trend_feed.php"><div class="icon">T</div><h3>Trend Feed</h3><p>Latest beauty trends</p></a>
    <a class="card" href="spin_win.php"><div class="icon">W</div><h3>Wheel</h3><p>Spin & win</p></a>
    <a class="card" href="games.html"><div class="icon">G</div><h3>Games</h3><p>Play & win rewards</p></a>
    <a class="card" href="booking.php"><div class="icon">H</div><h3>Bookings</h3><p>Your past bookings</p></a>  
    <a class="card" href="feedback.php"><div class="icon">F</div><h3>Feedback</h3><p>Share your review</p></a>
    <a class="card" href="settings.php"><div class="icon">⚙</div><h3>Settings</h3><p>Account preferences</p></a>

  </section>
</main>

<footer>
  © <span id="year"></span> Glow Byte — All Rights Reserved
</footer>

<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>

</body>
</html>
