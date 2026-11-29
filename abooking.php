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

/* ---------- UPDATE STATUS ---------- */
if (isset($_POST['action'], $_POST['booking_id'])) {
    $bookingId = (int)$_POST['booking_id'];

    if ($_POST['action'] === 'complete') {
        $conn->query("UPDATE booking SET status='completed' WHERE booking_id=$bookingId");
    }

    if ($_POST['action'] === 'cancel') {
        $conn->query("UPDATE booking SET status='cancel' WHERE booking_id=$bookingId");
    }
}

/* ---------- SEARCH ---------- */
$search = $_GET['search'] ?? '';
$searchSql = "";
if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $searchSql = "WHERE c.name LIKE '%$search%'";
}

/* ---------- STATS ---------- */
$total = $conn->query("SELECT COUNT(*) t FROM booking")->fetch_assoc()['t'];
$completed = $conn->query("SELECT COUNT(*) t FROM booking WHERE status='completed'")->fetch_assoc()['t'];
$booked = $conn->query("SELECT COUNT(*) t FROM booking WHERE status IN ('booked','pending','confirmed')")->fetch_assoc()['t'];
$cancelled = $conn->query("SELECT COUNT(*) t FROM booking WHERE status='cancel'")->fetch_assoc()['t'];

/* ---------- FETCH BOOKINGS ---------- */
$bookings = $conn->query(
    "SELECT 
        b.booking_id,
        c.name customer,
        b.item_name,
        (b.price * b.quantity) amount,
        b.status
     FROM booking b
     JOIN customer c ON b.cid = c.cid
     $searchSql
     ORDER BY b.booking_id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Bookings</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:Poppins,sans-serif;background:#fff8f5}
header{background:#ff007f;color:#fff;padding:16px 40px;display:flex;justify-content:space-between}
header a{color:#fff;text-decoration:none;margin-left:18px}

.container{max-width:1200px;margin:28px auto;padding:0 20px}
.panel{background:#fff;padding:16px;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.08)}

.chart{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:20px}
.chart-box{padding:16px;border-radius:14px;color:#fff;font-weight:600}
.total{background:#6366f1}
.completed{background:#16a34a}
.booked{background:#ff007f}
.cancel{background:#ef4444}

.search-box{display:flex;justify-content:flex-end;margin-bottom:12px}
.search-box input{padding:8px 12px;border-radius:8px;border:1px solid #ccc;width:240px}

.table-scroll{max-height:450px;overflow-y:auto}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee}

.status{padding:6px 12px;border-radius:20px;font-size:12px;font-weight:600}
.status.completed{background:#f0fdf4;color:#16a34a}
.status.booked{background:#fff0f6;color:#ff007f}
.status.confirmed{background:#ecfeff;color:#0284c7}
.status.cancel{background:#fff5f5;color:#ef4444}

.btn-small{
  border:none;padding:6px 10px;border-radius:8px;
  font-size:12px;font-weight:600;cursor:pointer
}
.btn-complete{background:#16a34a;color:#fff}
.btn-cancel{background:#ef4444;color:#fff}

footer{background:#222;color:#fff;text-align:center;padding:8px;margin-top:30px;font-size:12px}
</style>

<!-- 🔔 CONFIRMATION SCRIPT -->
<script>
function confirmCancel(form) {
  if (confirm("Are you sure you want to cancel this booking?")) {
    form.submit();
  }
  return false;
}
</script>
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

<h2>Bookings Overview</h2>

<!-- 📊 BOOKING CHART -->
<div class="chart">
  <div class="chart-box total">Total<br><h2><?php echo $total; ?></h2></div>
  <div class="chart-box completed">Completed<br><h2><?php echo $completed; ?></h2></div>
  <div class="chart-box booked">Booked<br><h2><?php echo $booked; ?></h2></div>
  <div class="chart-box cancel">Cancelled<br><h2><?php echo $cancelled; ?></h2></div>
</div>

<div class="panel">

<!-- 🔍 SEARCH -->
<form class="search-box" method="get">
  <input type="text" name="search" placeholder="Search by customer" value="<?php echo htmlspecialchars($search); ?>">
</form>

<div class="table-scroll">
<table>
<thead>
<tr>
  <th>ID</th>
  <th>Customer</th>
  <th>Service</th>
  <th>Amount</th>
  <th>Status</th>
  <th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = $bookings->fetch_assoc()) { ?>
<tr>
  <td>#BK-<?php echo $row['booking_id']; ?></td>
  <td><?php echo htmlspecialchars($row['customer']); ?></td>
  <td><?php echo htmlspecialchars($row['item_name']); ?></td>
  <td>₹<?php echo $row['amount']; ?></td>
  <td>
    <span class="status <?php echo strtolower($row['status']); ?>">
      <?php echo ucfirst($row['status']); ?>
    </span>
  </td>
  <td>
    <?php if ($row['status'] !== 'completed' && $row['status'] !== 'cancel') { ?>

      <!-- COMPLETE -->
      <form method="post" style="display:inline">
        <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
        <input type="hidden" name="action" value="complete">
        <button class="btn-small btn-complete">Complete</button>
      </form>

      <!-- CANCEL WITH CONFIRM -->
      <form method="post" style="display:inline" onsubmit="return confirmCancel(this);">
        <input type="hidden" name="booking_id" value="<?php echo $row['booking_id']; ?>">
        <input type="hidden" name="action" value="cancel">
        <button type="submit" class="btn-small btn-cancel">Cancel</button>
      </form>

    <?php } else { echo "—"; } ?>
  </td>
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
