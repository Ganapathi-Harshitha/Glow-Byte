<?php
session_start();

/* ---------- SECURITY ---------- */
if (!isset($_SESSION['aid']) || $_SESSION['role'] !== 'admin') {
    header("Location: Login.html");
    exit();
}

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ---------- ADMIN ---------- */
$adminName = $_SESSION['name'];

/* ---------- METRICS ---------- */
$totalBookings = $conn->query("SELECT COUNT(*) total FROM booking")->fetch_assoc()['total'] ?? 0;

$todayRevenue = $conn->query(
    "SELECT SUM(amount) total FROM payment
     WHERE DATE(payment_date)=CURDATE()
     AND payment_status IN ('Completed','Confirmed','Success')"
)->fetch_assoc()['total'] ?? 0;

$monthlyRevenue = $conn->query(
    "SELECT SUM(amount) total FROM payment
     WHERE MONTH(payment_date)=MONTH(CURDATE())"
)->fetch_assoc()['total'] ?? 0;

$customersCount = $conn->query("SELECT COUNT(*) total FROM customer")->fetch_assoc()['total'] ?? 0;

$servicesCount = $conn->query(
    "SELECT COUNT(DISTINCT item_name) total FROM booking"
)->fetch_assoc()['total'] ?? 0;

$cancelledCount = $conn->query(
    "SELECT COUNT(*) total FROM booking WHERE status='cancel'"
)->fetch_assoc()['total'] ?? 0;

$topServices = $conn->query(
    "SELECT item_name, COUNT(*) cnt FROM booking
     GROUP BY item_name ORDER BY cnt DESC LIMIT 3"
);

$recentBookings = $conn->query(
    "SELECT b.booking_id, c.name customer, b.item_name,
            (b.price*b.quantity) amount, b.status
     FROM booking b
     JOIN customer c ON b.cid=c.cid
     ORDER BY b.booking_id DESC LIMIT 8"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:Poppins,sans-serif;background:#fff8f5}
header{background:#ff007f;color:#fff;padding:16px 40px;display:flex;justify-content:space-between}
header a{color:#fff;text-decoration:none;margin-left:18px}
.container{max-width:1200px;margin:28px auto;padding:0 20px}

.top-row{
  display:flex;
  justify-content:space-between;
  align-items:center;
  flex-wrap:wrap;
}

.top-actions{
  display:flex;
  gap:10px;
}

.btn{
  background:#ff007f;
  color:#fff;
  border:none;
  padding:10px 14px;
  border-radius:10px;
  cursor:pointer;
  font-weight:600;
}

.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin:20px 0}
.card{background:#fff;padding:16px;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.08)}

.main{display:grid;grid-template-columns:2fr 1fr;gap:20px}
.panel{background:#fff;padding:16px;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.08)}

.table-scroll{max-height:260px;overflow-y:auto}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #eee}

.status{padding:6px 12px;border-radius:20px;font-size:12px;font-weight:600}
.status.completed{background:#f0fdf4;color:#16a34a}
.status.booked{background:#fff0f6;color:#ff007f}
.status.cancel{background:#fff5f5;color:#ef4444}

.quick-actions{margin-top:18px;display:flex;gap:12px}

footer{background:#222;color:#fff;text-align:center;padding:8px;margin-top:30px;font-size:12px}
</style>
</head>

<body>

<header>
<a href="admin.php"><strong>Glow Byte — Admin</strong></a>
  <nav>
    <a href="admin.php">Dashboard</a>
    <a href="abooking.php">Bookings</a>
    <a href="acustomer.php">Customers</a>
    <a href="staff.php">Staff</a>
    <a href="report.php">Reports</a>
    <a href="logout.php"><b>Logout</b></a>
  </nav>
</header>

<div class="container">

<div class="top-row">
  <div>
    <h2>Welcome, <?php echo htmlspecialchars($adminName); ?> 👋</h2>
    <p>Dashboard Overview</p>
  </div>

  <!-- 🔝 TOP RIGHT BUTTONS -->
  <div class="top-actions">
    <button class="btn" onclick="location.href='abooking.php'">View Bookings</button>
    <button class="btn" onclick="location.href='report.php'">Reports</button>
  </div>
</div>

<!-- SUMMARY -->
<div class="grid">
  <div class="card">Today's Bookings<br><b><?php echo $totalBookings; ?></b></div>
  <div class="card">Revenue (Today)<br><b>₹<?php echo number_format($todayRevenue); ?></b><br><small>₹<?php echo number_format($monthlyRevenue); ?> this month</small></div>
  <div class="card">Active Customers<br><b><?php echo $customersCount; ?></b></div>
  <div class="card">Services<br><b><?php echo $servicesCount; ?></b></div>
</div>

<div class="main">

<!-- LEFT -->
<div>
<div class="panel">
<h3>Recent Bookings</h3>
<div class="table-scroll">
<table>
<tr><th>ID</th><th>Customer</th><th>Service</th><th>Amount</th><th>Status</th></tr>
<?php while($r=$recentBookings->fetch_assoc()){ ?>
<tr>
<td>#BK-<?php echo $r['booking_id']; ?></td>
<td><?php echo $r['customer']; ?></td>
<td><?php echo $r['item_name']; ?></td>
<td>₹<?php echo $r['amount']; ?></td>
<td><span class="status <?php echo strtolower($r['status']); ?>"><?php echo ucfirst($r['status']); ?></span></td>
</tr>
<?php } ?>
</table>
</div>
</div>

<!-- ⬇️ QUICK ACTIONS -->
<div class="panel quick-actions">
  <button class="btn" onclick="location.href='staff.php'">Staff</button>
  <button class="btn" onclick="location.href='afeedback.php'">Feedback</button>
  <button class="btn" onclick="location.href='apayment.php'">Payment</button>

</div>
</div>

<!-- RIGHT -->
<div>
<div class="panel">
<h4>Today's Summary</h4>
<p>New bookings: <b><?php echo $totalBookings; ?></b></p>
<p>Revenue: <b>₹<?php echo number_format($todayRevenue); ?></b></p>
<p>Cancelled: <b><?php echo $cancelledCount; ?></b></p>
</div>

<div class="panel" style="margin-top:16px;">
<h4>Top Services</h4>
<?php while($t=$topServices->fetch_assoc()){ ?>
<p><?php echo $t['item_name']; ?> <span style="float:right"><?php echo $t['cnt']; ?></span></p>
<?php } ?>
</div>

</div>

</div>
</div>

<footer>© 2025 Glow Byte — All Rights Reserved.</footer>

</body>
</html>
