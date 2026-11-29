<?php
session_start();

/* ---------- LOGIN CHECK ---------- */
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed");
}

$cid = $_SESSION['cid'];
$msg = "";

/* ---------- PREVENT DUPLICATE FEEDBACK ---------- */
$check = $conn->prepare("
    SELECT feedback_id 
    FROM feedback 
    WHERE cid = ? AND DATE(created_at) = CURDATE()
");
$check->bind_param("i", $cid);
$check->execute();
$check->store_result();

/* ---------- SUBMIT FEEDBACK ---------- */
if (isset($_POST['submit']) && $check->num_rows == 0) {
    $message = trim($_POST['message']);
    $rating  = (int)$_POST['rating'];
    $mood    = $_POST['mood'];

    $stmt = $conn->prepare("
        INSERT INTO feedback (cid, message, rating, mood)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("isis", $cid, $message, $rating, $mood);
    $stmt->execute();

    $msg = "Thank you for your feedback ❤️";
}

/* ---------- FETCH ALL FEEDBACK ---------- */
$allFeedbacks = $conn->prepare("
    SELECT f.message, f.rating, f.mood, f.created_at, c.name
    FROM feedback f
    JOIN customer c ON f.cid = c.cid
    ORDER BY f.created_at DESC
");
$allFeedbacks->execute();
$allResult = $allFeedbacks->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback – Glow Byte</title>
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

/* ---------- HEADER ---------- */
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
}

.logout-btn{
  background:rgba(255,255,255,0.15);
  padding:8px 14px;
  border-radius:8px;
}

/* ---------- PAGE HEADER ---------- */
.page-header{
  background:#fff;
  text-align:center;
  padding:40px 20px;
  border-bottom:1px solid #e5e5e5;
}

.page-header h2{
  font-size:32px;
  font-weight:700;
}

.page-header p{
  margin-top:6px;
  color:#666;
}

/* ---------- CONTAINER ---------- */
.container{
  max-width:900px;
  margin:30px auto;
  padding:0 20px;
}

/* ---------- CARD ---------- */
.card{
  background:#fff;
  padding:28px;
  border-radius:16px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  margin-bottom:30px;
}

.card h3{
  margin-bottom:15px;
}

/* ---------- FORM ---------- */
textarea, select{
  width:100%;
  padding:12px;
  border-radius:8px;
  border:1px solid #ccc;
  font-family:'Poppins',sans-serif;
  margin-top:10px;
}

select{cursor:pointer}

/* ---------- STAR RATING ---------- */
.star-rating{
  display:flex;
  gap:6px;
  margin-bottom:10px;
}

.star-rating input{display:none}

.star-rating label{
  font-size:30px;
  color:#ccc;
  cursor:pointer;
  transition:0.2s;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label{
  color:#ff007f;
}

/* ---------- BUTTON ---------- */
.btn{
  background:#ff007f;
  color:white;
  padding:12px 22px;
  border:none;
  border-radius:10px;
  font-weight:600;
  cursor:pointer;
  margin-top:15px;
}

.btn:hover{background:#e60072}

/* ---------- SUCCESS MESSAGE ---------- */
.msg{
  text-align:center;
  color:#2e7d32;
  font-weight:600;
  margin-bottom:20px;
}

/* ---------- FEEDBACK LIST ---------- */
.feedback-item{
  padding:18px 0;
  border-bottom:1px solid #eee;
}

.feedback-header{
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.feedback-name{
  font-weight:600;
}

.feedback-stars{
  color:#ff007f;
  font-size:14px;
}

.feedback-item p{
  margin:8px 0;
  color:#555;
}

.feedback-meta{
  font-size:12px;
  color:#777;
}

/* ---------- FOOTER ---------- */
footer{
  background:#0b0b0b;
  color:#bbb;
  text-align:center;
  padding:22px;
  font-size:13px;
  margin-top:40px;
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
    <a href="logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<div class="page-header">
  <h2>Customer Feedback</h2>
  <p>We value your experience with Glow Byte</p>
</div>

<div class="container">

<?php if ($msg): ?>
<div class="msg"><?= $msg ?></div>
<?php endif; ?>

<!-- SUBMIT FEEDBACK -->
<div class="card">
<h3>Share Your Feedback</h3>

<?php if ($check->num_rows > 0): ?>
<p style="color:#d32f2f;">You’ve already submitted feedback today.</p>
<?php else: ?>

<form method="POST">

<div class="star-rating">
  <input type="radio" id="star5" name="rating" value="5" required><label for="star5">★</label>
  <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
  <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
  <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
  <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
</div>

<textarea name="message" rows="4" placeholder="Write your experience with Glow Byte…" required></textarea>

<select name="mood">
  <option value="Happy 😊">Happy 😊</option>
  <option value="Neutral 😐">Neutral 😐</option>
  <option value="Angry 😡">Angry 😡</option>
</select>

<button class="btn" name="submit">Submit Feedback</button>
</form>

<?php endif; ?>
</div>

<!-- ALL FEEDBACK -->
<div class="card">
<h3>What Customers Are Saying</h3>

<?php if ($allResult->num_rows == 0): ?>
<p>No feedback yet.</p>
<?php else: ?>

<?php while ($row = $allResult->fetch_assoc()): ?>
<div class="feedback-item">
  <div class="feedback-header">
    <div class="feedback-name"><?= htmlspecialchars($row['name']) ?></div>
    <div class="feedback-stars"><?= str_repeat("★", (int)$row['rating']) ?></div>
  </div>
  <p><?= htmlspecialchars($row['message']) ?></p>
  <div class="feedback-meta">
    <?= htmlspecialchars($row['mood']) ?> • <?= date("d M Y", strtotime($row['created_at'])) ?>
  </div>
</div>
<?php endwhile; ?>

<?php endif; ?>
</div>

</div>

<footer>
© 2025 Glow Byte | All Rights Reserved
</footer>

</body>
</html>
