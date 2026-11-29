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

/* ---------- SEARCH ---------- */
$search = $_GET['search'] ?? '';
$where = "";

if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $where = "WHERE c.name LIKE '%$search%'";
}

/* ---------- FETCH PAYMENTS ---------- */
$payments = $conn->query(
    "SELECT 
        p.payment_id,
        p.booking_id,
        c.name AS customer,
        p.amount,
        p.payment_method,
        p.payment_status,
        p.payment_date
     FROM payment p
     JOIN customer c ON p.cid = c.cid
     $where
     ORDER BY p.payment_date DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Payments</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:Poppins,sans-serif;background:#fff8f5}
header{
  background:#ff007f;color:#fff;padding:16px 40px;
  display:flex;justify-content:space-between;align-items:center
}
header a{color:#fff;text-decoration:none;margin-left:18px;font-weight:500}
header a:hover{color:#FFD700}

.container{max-width:1200px;margin:28px auto;padding:0 20px}

.panel{
  background:#fff;
  padding:16px;
  border-radius:14px;
  box-shadow:0 6px 20px rgba(0,0,0,.08)
}

.search-box{
  display:flex;
  justify-content:flex-end;
  margin-bottom:12px;
}
.search-box input{
  padding:8px 12px;
  border-radius:8px;
  border:1px solid #ccc;
  width:240px;
}

.table-scroll{
  max-height:500px;
  overflow-y:auto
}

table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}

.status{
  padding:6px 12px;
  border-radius:20px;
  font-size:12px;
  font-weight:600
}
.status.success{background:#f0fdf4;color:#16a34a}
.status.pending{background:#fff7ed;color:#ea580c}
.status.failed{background:#fff5f5;color:#ef4444}

footer{
  background:#222;
  color:#fff;
  text-align:center;
  padding:8px;
  margin-top:30px;
  font-size:12px
}
</style>
</head>

<body>

<!-- HEADER -->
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

<h2>Payments</h2>
<p class="small">All customer payments</p>

<div class="panel">

<!-- 🔍 SEARCH -->
<form class="search-box" method="get">
  <input type="text" name="search" placeholder="Search by customer name"
         value="<?php echo htmlspecialchars($search); ?>">
</form>

<div class="table-scroll">
<table>
<thead>
<tr>
  <th>Payment ID</th>
  <th>Booking ID</th>
  <th>Customer</th>
  <th>Amount (₹)</th>
  <th>Method</th>
  <th>Status</th>
  <th>Date</th>
</tr>
</thead>

<tbody>
<?php if ($payments->num_rows > 0) { ?>
<?php while ($row = $payments->fetch_assoc()) { ?>
<tr>
  <td>#P-<?php echo $row['payment_id']; ?></td>
  <td>#BK-<?php echo $row['booking_id']; ?></td>
  <td><?php echo htmlspecialchars($row['customer']); ?></td>
  <td>₹<?php echo number_format($row['amount']); ?></td>
  <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
  <td>
    <?php
      $statusClass = strtolower($row['payment_status']);
      if (!in_array($statusClass, ['success','pending','failed'])) {
          $statusClass = 'pending';
      }
    ?>
    <span class="status <?php echo $statusClass; ?>">
      <?php echo ucfirst($row['payment_status']); ?>
    </span>
  </td>
  <td><?php echo date("d M Y · h:i A", strtotime($row['payment_date'])); ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
  <td colspan="7" style="text-align:center;color:#777;">No payments found</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

<footer>
© 2025 Glow Byte — All Rights Reserved.
</footer>

</body>
</html>
