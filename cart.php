<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed");
}

$cid = $_SESSION['cid'];

/* Fetch cart items */
$stmt = $conn->prepare("
    SELECT cart_id, product_name, price, quantity
    FROM cart
    WHERE cid=?
");
$stmt->bind_param("i", $cid);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($cart_id, $product_name, $price, $quantity);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Your Cart - Glow Byte</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
/* ---------- GLOBAL LAYOUT FIX ---------- */
html, body {
  height: 100%;
}

body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #f7f7f8;
  color: #333;
  display: flex;
  flex-direction: column;
}

/* ---------- HEADER ---------- */
header{
  position: sticky;
  top: 0;
  background: #ff007f;
  padding: 15px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  z-index: 1000;
  color: white;
}

.header-left{
  display:flex;
  align-items:center;
  gap:10px;
}

.header-left h1{
  font-size:24px;
  font-weight:700;
}

.portal-text{
  font-size:13px;
  color:rgba(255,255,255,0.9);
}

/* 🔥 PERFECT ALIGNMENT FIX */
.header-right{
  display:flex;
  align-items:center;
  gap:30px;
}

.nav-link,
.logout-btn{
  display:flex;
  align-items:center;
  line-height:1;
  color:#fff;
  text-decoration:none;
  font-weight:600;
}

.nav-link{
  gap:6px;
}

.nav-link:hover{
  color:#ffe4ec;
}

.logout-btn{
  background:rgba(255,255,255,0.15);
  padding:8px 14px;
  border-radius:8px;
}

/* ---------- PAGE HEADER ---------- */
.cart-header{
  text-align:center;
  padding:40px 20px;
  background:#ffffff;
  border-bottom:1px solid #e5e5e5;
}

.cart-header h2{
  font-size:30px;
  font-weight:700;
}

.cart-header p{
  color:#666;
  font-size:14px;
  margin-top:6px;
}

/* ---------- MAIN CONTENT ---------- */
main{
  flex:1;
}

.cart-container{
  max-width:1000px;
  margin:40px auto;
  padding:0 20px;
}

/* ---------- CARD ---------- */
.cart-card{
  background:#fff;
  border-radius:14px;
  padding:25px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* ---------- TABLE ---------- */
table{
  width:100%;
  border-collapse:collapse;
}

th{
  text-align:left;
  padding:14px;
  background:#fafafa;
  color:#444;
  font-weight:600;
  border-bottom:1px solid #e5e5e5;
}

td{
  padding:14px;
  border-bottom:1px solid #eee;
}

td:nth-child(2),
td:nth-child(3),
td:nth-child(4){
  text-align:center;
}

/* ---------- SUMMARY ---------- */
.cart-summary{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-top:25px;
  padding-top:20px;
  border-top:1px dashed #ddd;
}

.total{
  font-size:20px;
  font-weight:700;
}

/* ---------- BUTTONS ---------- */
.btn{
  border:none;
  border-radius:8px;
  font-weight:600;
  cursor:pointer;
  transition:.25s;
}

.remove-btn{
  background:#f1f1f1;
  color:#444;
  padding:8px 14px;
}

.remove-btn:hover{
  background:#e2e2e2;
}

.pay{
  background:#ff007f;
  color:white;
  padding:14px 26px;
  font-size:15px;
}

.pay:hover{
  background:#e60072;
}

.continue-btn{
  display:inline-block;
  margin-top:30px;
  text-decoration:none;
  font-weight:600;
  color:#555;
}

.continue-btn:hover{
  color:#ff007f;
}

/* ---------- EMPTY CART ---------- */
.empty{
  text-align:center;
  padding:60px;
  background:#fff;
  border-radius:14px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.empty p{
  color:#777;
  margin-top:10px;
}

/* ---------- FOOTER (STICKS DOWN) ---------- */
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

<main>
  <div class="cart-header">
    <h2>Your Cart</h2>
    <p>Review your selected products</p>
  </div>

  <div class="cart-container">

  <?php if ($stmt->num_rows === 0): ?>

    <div class="empty">
      <h3>Your cart is empty 🛒</h3>
      <p>Add products to continue</p>
      <a href="customer.php" class="continue-btn">← Continue Shopping</a>
    </div>

  <?php else: ?>

    <div class="cart-card">
      <table>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Subtotal</th>
          <th></th>
        </tr>

        <?php
        $total = 0;
        while ($stmt->fetch()):
          $subtotal = $price * $quantity;
          $total += $subtotal;
        ?>
        <tr>
          <td><?= htmlspecialchars($product_name) ?></td>
          <td>₹<?= $price ?></td>
          <td><?= $quantity ?></td>
          <td>₹<?= $subtotal ?></td>
          <td>
            <form action="remove_from_cart.php" method="POST">
              <input type="hidden" name="cart_id" value="<?= $cart_id ?>">
              <button class="btn remove-btn">Remove</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </table>

      <div class="cart-summary">
        <div class="total">Total: ₹<?= $total ?></div>
        <form action="payment.php" method="POST">
          <input type="hidden" name="total_amount" value="<?= $total ?>">
          <button type="submit" class="btn pay">Proceed to Payment</button>
        </form>
      </div>
    </div>

    <a href="customer.php" class="continue-btn">← Continue Shopping</a>

  <?php endif; ?>

  </div>
</main>

<footer>
© 2025 Glow Byte | All Rights Reserved
</footer>

</body>
</html>
