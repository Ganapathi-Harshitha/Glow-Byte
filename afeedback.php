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

/* ---------- FETCH FEEDBACK ---------- */
$feedback = $conn->query(
    "SELECT 
        f.feedback_id,
        c.name AS customer,
        f.message,
        f.rating,
        f.mood,
        f.created_at
     FROM feedback f
     JOIN customer c ON f.cid = c.cid
     ORDER BY f.created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Feedback</title>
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

.table-scroll{max-height:500px;overflow-y:auto}

table{width:100%;border-collapse:collapse}
th,td{
  padding:12px;
  border-bottom:1px solid #eee;
  text-align:left;
  vertical-align:top
}

.rating{color:#FFD700;font-size:16px}
.mood{font-weight:600}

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

<h2>Customer Feedback</h2>
<p style="color:#777">What customers are saying</p>

<div class="panel">
<div class="table-scroll">

<table>
<thead>
<tr>
  <th>ID</th>
  <th>Customer</th>
  <th>Message</th>
  <th>Rating</th>
  <th>Mood</th>
  <th>Date</th>
</tr>
</thead>

<tbody>
<?php if ($feedback && $feedback->num_rows > 0) { ?>
<?php while ($row = $feedback->fetch_assoc()) { ?>
<tr>
  <td>#F-<?php echo $row['feedback_id']; ?></td>
  <td><?php echo htmlspecialchars($row['customer']); ?></td>
  <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>

  <td class="rating">
    <?php
      for ($i = 1; $i <= 5; $i++) {
        echo $i <= $row['rating'] ? "★" : "☆";
      }
    ?>
  </td>

  <td class="mood">
    <?php echo htmlspecialchars($row['mood']); ?>
  </td>

  <td><?php echo date("d M Y · h:i A", strtotime($row['created_at'])); ?></td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
  <td colspan="6" style="text-align:center;color:#777;">No feedback available</td>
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
