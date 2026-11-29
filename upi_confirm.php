<?php
// ❌ NO SESSION REQUIRED ON PHONE

if (!isset($_GET['amount']) || (int)$_GET['amount'] <= 0) {
    echo "Invalid or expired payment request";
    exit();
}

$amount = (int)$_GET['amount'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UPI Payment</title>

<!-- ✅ SAME CSS — NOT CHANGED -->
<style>
body{
  margin:0;
  background:#f2f4f7;
  font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.card{
  background:#fff;
  width:100%;
  max-width:360px;
  padding:24px;
  border-radius:14px;
  box-shadow:0 12px 30px rgba(0,0,0,0.12);
  text-align:center;
}
.amount{
  font-size:26px;
  font-weight:700;
  margin:20px 0;
}
.btn{
  width:100%;
  padding:14px;
  background:#16a34a;
  color:#fff;
  border:none;
  border-radius:10px;
  font-size:16px;
  font-weight:600;
}
.note{
  font-size:13px;
  color:#777;
  margin-top:12px;
}
</style>
</head>

<body>

<div class="card">
  <h3>Approve UPI Payment</h3>
  <p>Pay to <strong>GlowByte Merchant</strong></p>

  <div class="amount">₹<?= $amount ?></div>

  <form action="upi_done.php" method="POST">
    <input type="hidden" name="amount" value="<?= $amount ?>">
    <button class="btn">OK</button>
  </form>

  <div class="note">
    You may close this tab after approval
  </div>
</div>

</body>
</html>
