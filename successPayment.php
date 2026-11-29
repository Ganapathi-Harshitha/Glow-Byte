<?php
session_start();

/* 🔐 SESSION CHECK */
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

/* 🔐 ALLOW ONLY POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: booking.php");
    exit();
}

$conn = new mysqli("localhost","root","","project");
if ($conn->connect_error) {
    die("DB Error");
}

$cid    = $_SESSION['cid'];
$total  = (int) $_POST['total_amount'];
$method = $_POST['method'];

/* CREATE BOOKING REF */
$booking_ref = "GB-" . date("Ymd") . "-" . rand(1000,9999);

/* MOVE CART → BOOKING */
$stmt = $conn->prepare("
INSERT INTO booking (cid, item_name, price, quantity, status, booking_ref)
SELECT cid, product_name, price, quantity, 'Confirmed', ?
FROM cart WHERE cid=?
");
$stmt->bind_param("si", $booking_ref, $cid);
$stmt->execute();

/* GET BOOKING ID */
$get = $conn->prepare("
SELECT booking_id FROM booking WHERE booking_ref=? LIMIT 1
");
$get->bind_param("s", $booking_ref);
$get->execute();
$row = $get->get_result()->fetch_assoc();
$booking_id = $row['booking_id'];

/* SAVE PAYMENT */
$pay = $conn->prepare("
INSERT INTO payment (booking_id, cid, amount, payment_method, payment_status)
VALUES (?, ?, ?, ?, 'Success')
");
$pay->bind_param("iiis", $booking_id, $cid, $total, $method);
$pay->execute();

/* CLEAR CART */
$conn->query("DELETE FROM cart WHERE cid=$cid");
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Successful</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body{
  font-family:'Poppins',sans-serif;
  background:#e8f5e9;
  text-align:center;
  padding-top:100px;
}
.box{
  background:white;
  padding:30px;
  border-radius:14px;
  display:inline-block;
  box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
h2{color:#2e7d32}
button{
  background:#ff007f;
  border:none;
  color:white;
  padding:12px 20px;
  border-radius:8px;
  font-size:15px;
  margin:8px;
  cursor:pointer;
}
button:hover{opacity:0.9}
</style>
</head>

<body>
<div class="box">
  <div style="font-size:60px">✅</div>
  <h2>Payment Successful</h2>
  <p><b>Booking Ref:</b> <?= $booking_ref ?></p>
  <p><b>Amount Paid:</b> ₹<?= $total ?></p>
  <p><b>Payment Method:</b> <?= htmlspecialchars($method) ?></p>

  <br><br>

  <!-- ✅ SAFE NAVIGATION (SESSION SAFE) -->
  <form action="booking.php" method="get" style="display:inline;">
    <button type="submit">View My Bookings</button>
  </form>

  <form action="customer.php" method="get" style="display:inline;">
    <button type="submit">Dashboard</button>
  </form>
</div>
</body>
</html>
