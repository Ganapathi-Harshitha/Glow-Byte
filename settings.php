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
$message = "";
$error = "";

/* Fetch user */
$stmt = $conn->prepare("SELECT name, email, number, password FROM customer WHERE cid=?");
$stmt->bind_param("i", $cid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* Update */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $number = $_POST['phone'];

    $stmt = $conn->prepare("UPDATE customer SET name=?, email=?, number=? WHERE cid=?");
    $stmt->bind_param("sssi", $name, $email, $number, $cid);
    $stmt->execute();

    if (!empty($_POST['current_password']) || !empty($_POST['new_password'])) {

        if (!password_verify($_POST['current_password'], $user['password'])) {
            $error = "Current password is incorrect.";
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $error = "Passwords do not match.";
        } else {
            $hashed = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE customer SET password=? WHERE cid=?");
            $stmt->bind_param("si", $hashed, $cid);
            $stmt->execute();
            $message = "Password updated successfully.";
        }
    }

    if (!$error && !$message) {
        $message = "Profile updated successfully.";
    }

    $stmt = $conn->prepare("SELECT name, email, number, password FROM customer WHERE cid=?");
    $stmt->bind_param("i", $cid);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Account Settings - Glow Byte</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:'Poppins',sans-serif;
  background:#f7f7f8;
  color:#333;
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
  gap:28px;
}

.nav-link,
.logout-btn{
  display:flex;
  align-items:center;
  gap:6px;
  color:#fff;
  text-decoration:none;
  font-weight:600;
  line-height:1;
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
  padding:45px 20px;
  border-bottom:1px solid #eee;
}

.page-header h2{
  font-size:32px;
  font-weight:700;
}

.page-header p{
  color:#666;
  margin-top:8px;
}

/* ---------- CONTAINER ---------- */
.container{
  max-width:760px;
  margin:40px auto;
  padding:0 20px;
}

/* ---------- CARD ---------- */
.card{
  background:#fff;
  border-radius:14px;
  padding:32px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* ---------- ALERTS ---------- */
.success{
  background:#ecfdf5;
  color:#047857;
  padding:12px;
  border-radius:8px;
  margin-bottom:20px;
  text-align:center;
}

.error{
  background:#fff1f2;
  color:#be123c;
  padding:12px;
  border-radius:8px;
  margin-bottom:20px;
  text-align:center;
}

/* ---------- FORM ---------- */
.section-title{
  font-size:16px;
  font-weight:700;
  color:#111;
  margin-bottom:16px;
}

.form-group{
  margin-bottom:16px;
}

label{
  font-size:13px;
  font-weight:600;
  color:#555;
}

input{
  width:100%;
  padding:12px;
  border:1px solid #ddd;
  border-radius:8px;
  margin-top:6px;
}

input:focus{
  outline:none;
  border-color:#111;
}

hr{
  border:none;
  border-top:1px solid #eee;
  margin:28px 0;
}

/* ---------- SAVE BUTTON ---------- */
button{
  width:100%;
  background:#000;
  color:white;
  padding:14px;
  border:none;
  border-radius:10px;
  font-size:15px;
  font-weight:600;
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
}

button:disabled{
  background:#444;
  cursor:not-allowed;
}

/* ---------- SPINNER ---------- */
.spinner{
  width:18px;
  height:18px;
  border:3px solid rgba(255,255,255,0.4);
  border-top:3px solid #fff;
  border-radius:50%;
  animation:spin 0.8s linear infinite;
  display:none;
}

@keyframes spin{
  to{transform:rotate(360deg)}
}

/* ---------- FOOTER ---------- */
footer{
  background:#000;
  color:white;
  text-align:center;
  padding:18px;
  margin-top:60px;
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
    <a href="cart.php" class="nav-link">🛒 <span>Cart</span></a>
    <a href="customer.php" class="nav-link"><span>Dashboard</span></a>
    <a href="Logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<div class="page-header">
  <h2>Account Settings</h2>
  <p>Manage your profile and security</p>
</div>

<div class="container">
<div class="card">

<?php if($message): ?><div class="success"><?= $message ?></div><?php endif; ?>
<?php if($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

<form method="POST" onsubmit="showLoader(this)">

<div class="section-title">Profile Information</div>

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" name="phone" value="<?= htmlspecialchars($user['number']) ?>" required>
</div>

<hr>

<div class="section-title">Change Password</div>

<div class="form-group">
<label>Current Password</label>
<input type="password" name="current_password">
</div>

<div class="form-group">
<label>New Password</label>
<input type="password" name="new_password">
</div>

<div class="form-group">
<label>Confirm New Password</label>
<input type="password" name="confirm_password">
</div>

<button type="submit">
  <span class="btn-text">Save Changes</span>
  <span class="spinner"></span>
</button>

</form>

</div>
</div>

<footer>
© 2025 Glow Byte | All Rights Reserved
</footer>

<script>
function showLoader(form){
  const btn = form.querySelector("button");
  btn.disabled = true;
  btn.querySelector(".btn-text").innerText = "Saving...";
  btn.querySelector(".spinner").style.display = "inline-block";
}
</script>

</body>
</html>
