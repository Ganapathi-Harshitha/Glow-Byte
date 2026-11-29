<?php
session_start();

if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

/* 🔒 STRICT VALIDATION – REAL APP BEHAVIOUR */
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['total_amount'])) {
    echo "Invalid payment request";
    exit();
}

$total = (int) $_POST['total_amount'];

if ($total <= 0) {
    echo "Invalid payment amount";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment - Glow Byte</title>

<style>
body{
  margin:0;
  font-family:Poppins, sans-serif;
  background:#fff8f5;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

/* MAIN BOX */
.box{
  background:white;
  width:380px;
  padding:30px;
  border-radius:14px;
  box-shadow:0 12px 30px rgba(0,0,0,0.15);
  text-align:center;
  animation:fadeIn 0.6s ease;
}

@keyframes fadeIn{
  from{opacity:0; transform:translateY(20px)}
  to{opacity:1; transform:translateY(0)}
}

h2{
  color:#ff007f;
  margin-bottom:10px;
}

.amount{
  font-size:20px;
  font-weight:bold;
  margin-bottom:25px;
}

/* BUTTONS */
.option{
  width:100%;
  padding:14px;
  margin:10px 0;
  border:none;
  border-radius:8px;
  font-size:16px;
  cursor:pointer;
  transition:0.3s;
}

.card{background:#3f51b5;color:white}
.upi{background:#673ab7;color:white}
.cos{background:#2e7d32;color:white}

.option:hover{
  transform:scale(1.02);
  opacity:0.9;
}

/* PAYMENT SECTIONS */
.section{
  display:none;
  animation:slideUp 0.4s ease;
}

@keyframes slideUp{
  from{opacity:0; transform:translateY(15px)}
  to{opacity:1; transform:translateY(0)}
}

input{
  width:100%;
  padding:10px;
  margin:8px 0;
  border-radius:6px;
  border:1px solid #ccc;
}

.pay-btn{
  background:#ff007f;
  color:white;
  border:none;
  padding:12px;
  width:100%;
  border-radius:8px;
  font-size:16px;
  margin-top:10px;
  cursor:pointer;
}

.qr img{
  width:180px;
  margin:15px 0;
}

.back{
  margin-top:15px;
  font-size:14px;
  color:#777;
  cursor:pointer;
}
</style>
</head>

<body>

<div class="box">

<!-- DEFAULT OPTIONS -->
<div id="options">
  <h2>Choose Payment Method</h2>
  <div class="amount">₹<?= $total ?></div>

  <button class="option card" onclick="showCard()">💳 Card</button>
  <button class="option upi" onclick="showUPI()">📱 UPI</button>
  <button class="option cos" onclick="cashOnService()">💵 Cash on Service</button>
</div>

<!-- CARD -->
<div id="cardBox" class="section">
  <h2>Card Payment</h2>
  <div class="amount">₹<?= $total ?></div>

  <input type="text" placeholder="Card Number">
  <input type="text" placeholder="MM / YY">
  <input type="password" placeholder="CVV">

  <form action="successPayment.php" method="POST">
    <input type="hidden" name="total_amount" value="<?= $total ?>">
    <input type="hidden" name="method" value="Card">
    <button class="pay-btn">Pay Now</button>
  </form>

  <div class="back" onclick="goBack()">← Back</div>
</div>

<!-- UPI -->
<div id="upiBox" class="section">
  <h2>UPI Payment</h2>
  <div class="amount">₹<?= $total ?></div>

  <p>Scan using PhonePe / GPay / Paytm</p>

  <div class="qr">
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=glowbyte@upi">
  </div>

  <form action="successPayment.php" method="POST">
    <input type="hidden" name="total_amount" value="<?= $total ?>">
    <input type="hidden" name="method" value="UPI">
    <button class="pay-btn">Done</button>
  </form>

  <div class="back" onclick="goBack()">← Back</div>
</div>

</div>

<script>
function hideAll(){
  document.getElementById("options").style.display="none";
  document.getElementById("cardBox").style.display="none";
  document.getElementById("upiBox").style.display="none";
}

function showCard(){
  hideAll();
  document.getElementById("cardBox").style.display="block";
}

function showUPI(){
  hideAll();
  document.getElementById("upiBox").style.display="block";
}

function goBack(){
  hideAll();
  document.getElementById("options").style.display="block";
}

function cashOnService(){
  if(confirm("Confirm Cash on Service booking?")){
    let form = document.createElement("form");
    form.method = "POST";
    form.action = "successPayment.php";

    form.innerHTML = `
      <input type="hidden" name="total_amount" value="<?= $total ?>">
      <input type="hidden" name="method" value="Cash on Service">
    `;

    document.body.appendChild(form);
    form.submit();
  }
}
</script>

</body>
</html>
