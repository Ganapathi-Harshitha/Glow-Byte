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

/* ---------- ADD / UPDATE STAFF ---------- */
if (isset($_POST['save_staff'])) {
    $sid    = $_POST['sid'] ?? '';
    $name   = $_POST['name'];
    $age    = $_POST['age'];
    $phone  = $_POST['phone'];
    $email  = $_POST['email'];
    $salary = $_POST['salary'];
    $post   = $_POST['post'];

    if ($sid == '') {
        // ADD
        $stmt = $conn->prepare(
            "INSERT INTO staff (name, age, phone, email, salary, post)
             VALUES (?,?,?,?,?,?)"
        );
        $stmt->bind_param("sissis", $name, $age, $phone, $email, $salary, $post);
    } else {
        // UPDATE
        $stmt = $conn->prepare(
            "UPDATE staff SET name=?, age=?, phone=?, email=?, salary=?, post=? WHERE sid=?"
        );
        $stmt->bind_param("sissisi", $name, $age, $phone, $email, $salary, $post, $sid);
    }
    $stmt->execute();
    header("Location: staff.php");
    exit();
}

/* ---------- DELETE STAFF ---------- */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM staff WHERE sid=$id");
    header("Location: staff.php");
    exit();
}

/* ---------- EDIT STAFF ---------- */
$editData = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $editData = $conn->query("SELECT * FROM staff WHERE sid=$id")->fetch_assoc();
}

/* ---------- SEARCH ---------- */
$search = $_GET['search'] ?? '';
$where = "";
if ($search !== '') {
    $search = $conn->real_escape_string($search);
    $where = "WHERE name LIKE '%$search%' OR post LIKE '%$search%'";
}

/* ---------- FETCH STAFF ---------- */
$staff = $conn->query("SELECT * FROM staff $where ORDER BY sid DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Staff</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:Poppins,sans-serif;background:#fff8f5}
header{background:#ff007f;color:#fff;padding:16px 40px;display:flex;justify-content:space-between}
header a{color:#fff;text-decoration:none;margin-left:18px}

.container{max-width:1200px;margin:28px auto;padding:0 20px}

.panel{background:#fff;padding:16px;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.08);margin-bottom:20px}

input,select{
  padding:8px 10px;border-radius:8px;border:1px solid #ccc;width:100%
}
.form-grid{
  display:grid;grid-template-columns:repeat(3,1fr);gap:12px
}
.btn{
  background:#ff007f;color:#fff;border:none;
  padding:10px 14px;border-radius:10px;cursor:pointer;font-weight:600
}
.btn-edit{background:#2563eb}
.btn-del{background:#ef4444}
.search-box{display:flex;justify-content:flex-end;margin-bottom:12px}
.search-box input{width:240px}

table{width:100%;border-collapse:collapse}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}

footer{background:#222;color:#fff;text-align:center;padding:8px;margin-top:30px;font-size:12px}
</style>

<script>
function confirmDelete(){
  return confirm("Are you sure you want to delete this staff member?");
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

<h2>Staff Management</h2>

<!-- ➕ ADD / EDIT FORM -->
<div class="panel">
<h3><?php echo $editData ? "Edit Staff" : "Add Staff"; ?></h3>

<form method="post">
<input type="hidden" name="sid" value="<?php echo $editData['sid'] ?? ''; ?>">

<div class="form-grid">
<input name="name" placeholder="Name" required value="<?php echo $editData['name'] ?? ''; ?>">
<input name="age" type="number" placeholder="Age" required value="<?php echo $editData['age'] ?? ''; ?>">
<input name="phone" placeholder="Phone" required value="<?php echo $editData['phone'] ?? ''; ?>">
<input name="email" type="email" placeholder="Email" required value="<?php echo $editData['email'] ?? ''; ?>">
<input name="salary" type="number" placeholder="Salary" required value="<?php echo $editData['salary'] ?? ''; ?>">
<input name="post" placeholder="Post" required value="<?php echo $editData['post'] ?? ''; ?>">
</div>

<br>
<button class="btn" name="save_staff">
<?php echo $editData ? "Update Staff" : "Add Staff"; ?>
</button>
</form>
</div>

<!-- 🔍 SEARCH -->
<form class="search-box" method="get">
<input type="text" name="search" placeholder="Search staff..." value="<?php echo htmlspecialchars($search); ?>">
</form>

<!-- 📋 STAFF TABLE -->
<div class="panel">
<table>
<tr>
<th>ID</th><th>Name</th><th>Age</th><th>Phone</th><th>Email</th><th>Salary</th><th>Post</th><th>Actions</th>
</tr>

<?php while($s=$staff->fetch_assoc()){ ?>
<tr>
<td>#S-<?php echo $s['sid']; ?></td>
<td><?php echo $s['name']; ?></td>
<td><?php echo $s['age']; ?></td>
<td><?php echo $s['phone']; ?></td>
<td><?php echo $s['email']; ?></td>
<td>₹<?php echo number_format($s['salary']); ?></td>
<td><?php echo $s['post']; ?></td>
<td>
  <a class="btn btn-edit" href="staff.php?edit=<?php echo $s['sid']; ?>">Edit</a>
  <a class="btn btn-del" href="staff.php?delete=<?php echo $s['sid']; ?>" onclick="return confirmDelete();">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

</div>

<footer>© 2025 Glow Byte — All Rights Reserved.</footer>

</body>
</html>
