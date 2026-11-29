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

/* ---------- FETCH SERVICES ---------- */
$services = $conn->query(
    "SELECT 
        item_name AS service,
        COUNT(*) AS total_bookings,
        SUM(price * quantity) AS revenue
     FROM booking
     GROUP BY item_name
     ORDER BY total_bookings DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Services</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:Poppins,sans-serif;background:#fff8f5}
header{background:#ff007f;color:#fff;padding:16px 40px;display:flex;justify-content:space-between;align-items:center}
header a{color:#fff;text-decoration:none;margin-left:18px;font-weight:500}
header a:hover{color:#FFD700}

.container{max-width:1200px;margin:28px auto;padding:0 20px}

.panel{
  background:#fff;
  padding:16px;
  border-radius:14px;
  box-shadow:0 6px 20px rgba(0,0,0,.08)
}

.table-scroll{
  max-height:500px;
  overflow-y:auto
}

table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}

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

<!-- HEADER (SAME AS ADMIN) -->
<header>
  <strong>Glow Byte — Admin</strong>
  <nav>
    <a href="admin.php">Dashboard</a>
    <a href="abooking.php">Bookings</a>
    <a href="service.php"><b>Services</b></a>
    <a href="acustomer.php">Customers</a>
    <a href="staff.php">Staff</a>
    <a href="report.php">Reports</a>
    <a href="logout.php"><b>Logout</b></a>
  </nav>
</header>

<div class="container">

<h2>Services</h2>
<p class="sub">Overview of services offered</p>

<div class="panel">
<div class="table-scroll">

<table>
<thead>
<tr>
  <th>Service Name</th>
  <th>Total Bookings</th>
  <th>Total Revenue (₹)</th>
</tr>
</thead>

<tbody>
<?php if ($services->num_rows > 0) { ?>
<?php while ($row = $services->fetch_assoc()) { ?>
<tr>
  <td><?php echo htmlspecialchars($row['service']); ?></td>
  <td><?php echo $row['total_bookings']; ?></td>
  <td>₹<?php echo number_format($row['revenue']); ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
  <td colspan="3" style="text-align:center;color:#777;">No services found</td>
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
