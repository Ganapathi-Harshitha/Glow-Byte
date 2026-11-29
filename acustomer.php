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

/* ---------- FETCH CUSTOMERS ---------- */
$customers = $conn->query(
    "SELECT 
        c.cid,
        c.name,
        c.email,
        c.number,
        COUNT(b.booking_id) AS total_bookings,
        COALESCE(SUM(b.price * b.quantity),0) AS total_spent
     FROM customer c
     LEFT JOIN booking b ON c.cid = b.cid
     $where
     GROUP BY c.cid
     ORDER BY c.cid DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Customers</title>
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
    <a href="staff.php">Staff</a>
    <a href="report.php">Reports</a>
    <a href="logout.php"><b>Logout</b></a>
  </nav>
</header>

<div class="container">

<h2>Customers</h2>
<p class="sub">Registered customers overview</p>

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
  <th>Customer ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Total Bookings</th>
  <th>Total Spent (₹)</th>
</tr>
</thead>

<tbody>
<?php if ($customers->num_rows > 0) { ?>
<?php while ($row = $customers->fetch_assoc()) { ?>
<tr>
  <td>#C-<?php echo $row['cid']; ?></td>
  <td><?php echo htmlspecialchars($row['name']); ?></td>
  <td><?php echo htmlspecialchars($row['email']); ?></td>
  <td><?php echo htmlspecialchars($row['number']); ?></td>
  <td><?php echo $row['total_bookings']; ?></td>
  <td>₹<?php echo number_format($row['total_spent']); ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
  <td colspan="6" style="text-align:center;color:#777;">No customers found</td>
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
