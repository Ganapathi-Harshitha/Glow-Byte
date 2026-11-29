<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

$conn = new mysqli("localhost","root","","project");
if ($conn->connect_error) {
    die("Database connection failed");
}

$products = $conn->query("SELECT * FROM beauty_box");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Beauty Box – Glow Byte</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:'Poppins',sans-serif;
  background:#f7f7f8;
  color:#333;
  padding-top:78px;
}

/* ---------- FIXED HEADER ---------- */
header{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  background:#ff007f;
  padding:15px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  z-index:1000;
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

.nav-link,
.logout-btn{
  color:#fff;
  text-decoration:none;
  font-weight:600;
  display:flex;
  align-items:center;
  line-height:1;
}

.nav-link{gap:6px}

.logout-btn{
  background:rgba(255,255,255,0.15);
  padding:8px 14px;
  border-radius:8px;
}

/* ---------- PAGE HEADER ---------- */
.page-header{
  background:#fff;
  padding:40px 20px;
  text-align:center;
  border-bottom:1px solid #e5e5e5;
}

.page-header h2{
  font-size:32px;
  font-weight:700;
}

.page-header p{
  margin-top:8px;
  color:#666;
}

/* ---------- PRODUCTS GRID ---------- */
.products{
  max-width:1200px;
  margin:40px auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
  gap:25px;
  padding:0 20px;
}

.card{
  background:#fff;
  border-radius:16px;
  box-shadow:0 10px 28px rgba(0,0,0,0.08);
  padding:16px;
  text-align:center;
  transition:0.3s;
}

.card:hover{
  transform:translateY(-6px);
  box-shadow:0 16px 36px rgba(0,0,0,0.12);
}

.card img{
  width:100%;
  height:180px;
  object-fit:cover;
  border-radius:12px;
}

.card h4{
  margin:12px 0 4px;
  font-size:16px;
  font-weight:600;
}

.card p{
  color:#555;
  font-weight:600;
}

/* ---------- CHECKBOX ---------- */
.card input{
  margin-top:12px;
  transform:scale(1.4);
  cursor:pointer;
}

/* ---------- SUMMARY ---------- */
.summary{
  max-width:1200px;
  margin:20px auto 70px;
  background:#fff;
  padding:25px 30px;
  border-radius:16px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:20px;
  flex-wrap:wrap;
}

.summary-left{
  display:flex;
  flex-direction:column;
  gap:6px;
}

.selected-count{
  font-size:14px;
  font-weight:600;
  color:#ff007f;
}

.total{
  font-size:22px;
  font-weight:700;
  color:#2e7d32;
}

button{
  background:#ff007f;
  color:white;
  border:none;
  padding:14px 26px;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
  transition:0.3s;
}

button:hover{
  background:#e60072;
}

/* ---------- FOOTER ---------- */
footer{
  background:#0b0b0b;
  color:#bbb;
  text-align:center;
  padding:22px;
  font-size:13px;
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
    <a href="cart.php" class="nav-link">🛒 Cart</a>
    <a href="customer.php" class="nav-link">Dashboard</a>
    <a href="logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header">
  <h2>Customize Your Beauty Box</h2>
  <p>Select up to <b>5 products</b> to create your perfect box ✨</p>
</div>

<!-- FORM -->
<form method="POST" action="add_beauty_box_to_cart.php">

<div class="products">
<?php while($p = $products->fetch_assoc()): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($p['image']) ?>" alt="Product">
    <h4><?= htmlspecialchars($p['product_name']) ?></h4>
    <p>₹<?= $p['price'] ?></p>

    <input type="checkbox"
           name="products[]"
           value="<?= $p['product_id'] ?>"
           data-price="<?= $p['price'] ?>"
           onchange="handleSelection(this)">
  </div>
<?php endwhile; ?>
</div>

<div class="summary">
  <div class="summary-left">
    <div class="selected-count">
      Selected: <span id="count">0</span> / 5
    </div>
    <div class="total">
      Total: ₹<span id="total">0</span>
    </div>
  </div>

  <button type="submit">Add Beauty Box to Cart</button>
</div>

</form>

<footer>
© 2025 Glow Byte | Beauty Box
</footer>

<script>
const MAX_ITEMS = 5;
let currentTotal = 0;

function handleSelection(cb){
  const checked = document.querySelectorAll("input[type=checkbox]:checked");

  if (checked.length > MAX_ITEMS){
    alert("You can select only 5 products in one Beauty Box 💄");
    cb.checked = false;
    return;
  }

  updateSelectedCount(checked.length);
  calculateTotal();
}

function updateSelectedCount(count){
  document.getElementById("count").innerText = count;
}

function calculateTotal(){
  let newTotal = 0;
  document.querySelectorAll("input[type=checkbox]:checked")
    .forEach(cb => newTotal += parseInt(cb.dataset.price));

  animateTotal(currentTotal, newTotal);
  currentTotal = newTotal;
}

/* ---------- ANIMATED PRICE COUNT ---------- */
function animateTotal(from, to){
  const el = document.getElementById("total");
  const duration = 300;
  const start = performance.now();

  function animate(time){
    const progress = Math.min((time - start) / duration, 1);
    const value = Math.floor(from + (to - from) * progress);
    el.innerText = value;
    if (progress < 1) requestAnimationFrame(animate);
  }

  requestAnimationFrame(animate);
}
</script>

</body>
</html>
