<?php
// services.php — list services (sid, sname, cost)

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

$servername = "localhost";
$dbuser     = "root";
$dbpass     = "";
$dbname     = "project";

// connect
$conn = new mysqli($servername, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("DB connection failed: " . htmlspecialchars($conn->connect_error));
}

// helpers
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fmtINR($v){ return '₹' . number_format((float)$v, 0); }

// input
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$page   = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;
$offset  = ($page - 1) * $perPage;

$whereSql = "";
$params = [];
$types = "";

if ($search !== '') {
    // search by sid or service name
    $whereSql = "WHERE sid LIKE ? OR sname LIKE ?";
    $like = "%$search%";
    $params = [$like, $like];
    $types = "ss";
}

// count total
$countSql = "SELECT COUNT(*) AS cnt FROM services $whereSql";
$totalRows = 0;

if ($whereSql === '') {
    $rs = $conn->query($countSql);
    if ($rs) {
        $totalRows = (int)$rs->fetch_assoc()['cnt'];
        $rs->free();
    }
} else {
    $stmt = $conn->prepare($countSql);
    if ($stmt === false) die("Prepare failed: " . htmlspecialchars($conn->error));
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    $totalRows = (int)$r['cnt'];
    $stmt->close();
}

$totalPages = max(1, (int)ceil($totalRows / $perPage));

// main query
$sql = "SELECT sid, sname, cost
        FROM services
        $whereSql
        ORDER BY sid ASC
        LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if ($stmt === false) die("Prepare failed: " . htmlspecialchars($conn->error));

if ($whereSql === '') {
    $stmt->bind_param("ii", $perPage, $offset);
} else {
    $bindTypes = $types . "ii";
    $bindParams = array_merge($params, [$perPage, $offset]);
    $refs = [];
    foreach ($bindParams as $k => $v) $refs[$k] = &$bindParams[$k];
    array_unshift($refs, $bindTypes);
    call_user_func_array([$stmt, 'bind_param'], $refs);
}

$stmt->execute();
$res = $stmt->get_result();
$rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Glow Byte — Services</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
:root{
    --accent:#ff007f;
    --accent-dark:#cc0066;
    --bg:#fff8f5;
    --muted:#666;
    --card:#fff;
    --shadow:rgba(0,0,0,0.06);
}
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:var(--bg);
    color:#222;
    min-height:100vh;           /* for footer at bottom */
    display:flex;               /* flex layout */
    flex-direction:column;      /* header -> content -> footer */
}
/* header like dashboard */
header{
    position:sticky;
    top:0;
    z-index:1000;
    background:var(--accent);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:16px 40px;
}
header .brand{ display:flex; align-items:center; gap:12px; }
nav a{ color:#fff; text-decoration:none; margin-left:18px; font-weight:500; }
nav a:hover{ color:#FFD700; }

.container{
    max-width:1100px;
    margin:30px auto;
    padding:0 20px;
    flex:1;                     /* take remaining height, push footer down */
}
.card{ background:white; padding:20px; border-radius:12px; box-shadow:0 8px 20px var(--shadow); }

input{ padding:8px; border:1px solid #ddd; border-radius:8px; min-width:200px; }

.btn{ background:var(--accent); color:white; padding:8px 12px; border-radius:8px; text-decoration:none; font-weight:600; border:0; cursor:pointer; }
.btn:hover{ background:var(--accent-dark); }

table{ width:100%; border-collapse:collapse; margin-top:12px; }
thead th{ background:#ffe5f0; padding:12px; text-align:left; }
td{ padding:10px; border-bottom:1px solid #f3e6f0; vertical-align:middle; }
tr:hover td{ background:#fff0f7; }

.small{ font-size:0.92rem; color:var(--muted); }
.pager{ display:flex; gap:8px; align-items:center; margin-top:12px; flex-wrap:wrap; }
.pager a{ padding:6px 10px; border-radius:8px; background:#f8f8f8; color:#333; text-decoration:none; }

/* Full-width compact footer (same vibe as other admin pages) */
footer{
    width:100%;
    background:#222;
    color:#fff;
    text-align:center;
    padding:6px 0;
    font-size:12px;
    margin-top:auto;            /* stick to bottom when content is short */
}
</style>
</head>
<body>

<header>
    <div class="brand">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" aria-hidden>
            <rect x="2" y="2" width="20" height="20" rx="6" fill="#fff" opacity="0.06"/>
            <path d="M7 12c1.5-3.5 8-3 9 0" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        <h1 style="margin:0; font-size:1.2rem;">Glow Byte — Admin</h1>
    </div>

    <nav>
      <a href="admin.html">Dashboard</a>
      <a href="abooking.php">Bookings</a>
      <a href="service.php">Services</a>
      <a href="acustomer.php">Customers</a>
      <a href="staff.php">Staff</a>
      <a href="report.html">Reports</a>
      <a href="HomePage.html" style="margin-left:12px;font-weight:700;">Logout</a>
    </nav>
</header>

<div class="container">
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <div>
        <h2 style="margin:0 0 6px 0;">Services</h2>
        <div class="small">Service list</div>
      </div>

      <div style="display:flex;gap:8px;align-items:center;">
        <form method="get" style="display:flex;gap:8px;align-items:center;margin:0;">
          <input type="text" name="q" placeholder="Search sid / service name" value="<?php echo e($search); ?>">
          <button class="btn" type="submit">Search</button>
        </form>
        <a class="btn" href="add_service.php" style="margin-left:8px;">+ Add Service</a>
      </div>
    </div>

    <table aria-label="Services table">
      <thead>
        <tr>
          <th>SID</th>
          <th>Service Name</th>
          <th>Cost</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($rows) === 0): ?>
          <tr><td colspan="4" class="small" style="text-align:center;padding:18px;">No services found.</td></tr>
        <?php else: foreach ($rows as $r): ?>
          <tr>
            <td><?php echo e($r['sid']); ?></td>
            <td style="font-weight:700;"><?php echo e($r['sname']); ?></td>
            <td><?php echo e(fmtINR($r['cost'])); ?></td>
            <td>
              <a class="btn" href="view_service.php?sid=<?php echo urlencode($r['sid']); ?>" style="padding:6px 10px;">View</a>
              <a class="btn" href="edit_service.php?sid=<?php echo urlencode($r['sid']); ?>" style="background:#eee;color:#111;margin-left:6px;padding:6px 10px;text-decoration:none;font-weight:600;">Edit</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>

    <div class="pager" style="margin-top:12px;">
      <?php if ($page > 1): ?>
        <a class="btn" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">&laquo; Prev</a>
      <?php endif; ?>

      <span class="small">Page <?php echo $page; ?> of <?php echo $totalPages; ?> (<?php echo $totalRows; ?>)</span>

      <?php if ($page < $totalPages): ?>
        <a class="btn" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">Next &raquo;</a>
      <?php endif; ?>
    </div>

  </div>
</div>

<footer>
  &copy; 2025 Glow Byte — Admin Panel. All Rights Reserved.
</footer>

</body>
</html>
