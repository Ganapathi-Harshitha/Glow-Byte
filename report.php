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

/* ---------- PROFIT / LOSS (YEAR + MONTH) ---------- */
$profitLabels = [];
$profitValues = [];

$profitQ = $conn->query("
    SELECT 
        DATE_FORMAT(payment_date, '%b %Y') AS month,
        SUM(amount) AS total
    FROM payment
    GROUP BY YEAR(payment_date), MONTH(payment_date)
    ORDER BY YEAR(payment_date), MONTH(payment_date)
");

while ($row = $profitQ->fetch_assoc()) {
    $profitLabels[] = $row['month'];
    $profitValues[] = (int)$row['total'];
}

/* ---------- TOP BOOKED SERVICES ---------- */
$serviceLabels = [];
$serviceValues = [];

$serviceQ = $conn->query("
    SELECT 
        item_name, 
        COUNT(*) AS total
    FROM booking
    GROUP BY item_name
    ORDER BY total DESC
");

while ($row = $serviceQ->fetch_assoc()) {
    $serviceLabels[] = $row['item_name'];
    $serviceValues[] = (int)$row['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Glow Byte — Reports</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:Poppins,sans-serif;background:#fff8f5}
header{background:#ff007f;color:#fff;padding:16px 40px;display:flex;justify-content:space-between;align-items:center}
header a{color:#fff;text-decoration:none;margin-left:18px;font-weight:500}
header a:hover{color:#FFD700}

.container{max-width:1200px;margin:28px auto;padding:0 20px}
.card{background:#fff;padding:16px;border-radius:14px;box-shadow:0 6px 20px rgba(0,0,0,.08)}

.controls{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
select,button{padding:8px 10px;border-radius:8px;border:1px solid #eee;font-weight:600}
button.primary{background:#ff007f;color:#fff;border:none}

.layout{display:flex;gap:20px}
@media(max-width:900px){.layout{flex-direction:column}}

.chart-area{flex:1}
.side{width:280px;background:#fff;padding:12px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.08)}

.meta-list{list-style:none;padding:0;margin:0}
.meta-list li{
  display:flex;
  justify-content:space-between;
  background:#fff7fb;
  padding:8px;
  border-radius:8px;
  margin-bottom:6px;
  font-weight:700
}

canvas{height:360px!important}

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
<h2>Reports</h2>

<div class="card">

<div class="controls">
  <select id="metric">
    <option value="profit">Profit / Loss (Monthly)</option>
    <option value="services">Top Booked Services</option>
  </select>

  <select id="chartType">
    <option value="bar">Bar</option>
    <option value="pie">Pie</option>
  </select>

  <button class="primary" onclick="updateChart()">Refresh</button>
</div>

<div class="layout">
  <div class="chart-area">
    <canvas id="myChart"></canvas>
  </div>

  <aside class="side">
    <ul class="meta-list" id="stats"></ul>
  </aside>
</div>

</div>
</div>

<footer>© 2025 Glow Byte — Admin Panel</footer>

<script>
const profitLabels = <?php echo json_encode($profitLabels); ?>;
const profitValues = <?php echo json_encode($profitValues); ?>;

const serviceLabels = <?php echo json_encode($serviceLabels); ?>;
const serviceValues = <?php echo json_encode($serviceValues); ?>;

let chart;

function updateChart(){
  const metric = document.getElementById('metric').value;
  const type = document.getElementById('chartType').value;

  let labels = metric === 'profit' ? profitLabels : serviceLabels;
  let data   = metric === 'profit' ? profitValues : serviceValues;

  if(chart) chart.destroy();

  chart = new Chart(document.getElementById('myChart'), {
    type: (metric === 'profit' && type === 'pie') ? 'bar' : type,
    data: {
      labels: labels,
      datasets: [{
        label: metric === 'profit' ? 'Amount (₹)' : 'Bookings',
        data: data,
        backgroundColor: [
          '#ff6384','#36a2eb','#ffcd56','#4ade80','#a855f7','#f97316'
        ]
      }]
    },
    options: {
      responsive:true,
      plugins:{ legend:{ position:'bottom' } },
      scales: metric === 'profit' ? { y:{ beginAtZero:true } } : {}
    }
  });

  updateStats(metric, data, labels);
}

function updateStats(metric, data, labels){
  const ul = document.getElementById('stats');
  ul.innerHTML = '';

  if(metric === 'profit'){
    const total = data.reduce((a,b)=>a+b,0);
    ul.innerHTML += `<li><span>Total Revenue</span><span>₹${total}</span></li>`;
    ul.innerHTML += `<li><span>Months</span><span>${labels.length}</span></li>`;
  } else {
    const total = data.reduce((a,b)=>a+b,0);
    ul.innerHTML += `<li><span>Total Bookings</span><span>${total}</span></li>`;
    ul.innerHTML += `<li><span>Services</span><span>${labels.length}</span></li>`;
  }
}

updateChart();
</script>

</body>
</html>
