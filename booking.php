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

/*
  Get ONE booking_id per booking_ref
  Then join payment once per booking
*/
$sql = "
SELECT 
  b.booking_ref,
  b.item_name,
  b.price,
  b.quantity,
  b.status,
  p.payment_method,
  p.payment_status,
  p.payment_date
FROM booking b
LEFT JOIN (
  SELECT booking_ref, MIN(booking_id) AS booking_id
  FROM booking
  GROUP BY booking_ref
) pb ON b.booking_ref = pb.booking_ref
LEFT JOIN payment p ON p.booking_id = pb.booking_id
WHERE b.cid = ?
ORDER BY b.booking_id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cid);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings - Glow Byte</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}

body{
  font-family:'Poppins',sans-serif;
  background:#f7f7f8;
  color:#333;
  display:flex;
  flex-direction:column;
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

.header-left{display:flex;align-items:center;gap:10px}
.header-left h1{color:#fff;font-size:24px;font-weight:700}
.portal-text{font-size:13px;color:rgba(255,255,255,0.9)}

.header-right{
  display:flex;
  align-items:center;
  gap:30px;
}

.nav-link,
.logout-btn{
  display:flex;
  align-items:center;
  line-height:1;
  color:#fff;
  text-decoration:none;
  font-weight:600;
}

.nav-link{gap:6px}
.logout-btn{
  background:rgba(255,255,255,0.15);
  padding:8px 14px;
  border-radius:8px;
}

/* ---------- PAGE HEADER ---------- */
.page-header{
  text-align:center;
  padding:40px 20px;
  background:#fff;
  border-bottom:1px solid #e5e5e5;
}

.page-header h2{font-size:32px;font-weight:700}
.page-header p{color:#666;margin-top:6px}

/* ---------- FILTER BAR ---------- */
.filters{
  max-width:1200px;
  margin:30px auto 0;
  padding:0 20px;
  display:flex;
  gap:15px;
  flex-wrap:wrap;
}

.filters input,
.filters select{
  padding:10px 14px;
  border:1px solid #ddd;
  border-radius:8px;
  font-family:'Poppins',sans-serif;
  font-size:14px;
}

.filters input{
  flex:1;
  min-width:220px;
}

#searchBtn{
  background:#ff007f;
  color:white;
  border:none;
  padding:10px 22px;
  border-radius:8px;
  font-weight:600;
  cursor:pointer;
}

#searchBtn:hover{
  background:#e60072;
}

/* ---------- MAIN ---------- */
main{flex:1}

.container{
  max-width:1200px;
  margin:30px auto;
  padding:0 20px;
}

/* ---------- BOOKING CARD ---------- */
.booking-card{
  background:#fff;
  border-radius:14px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  margin-bottom:30px;
  overflow:hidden;
}

.booking-header{
  padding:16px 20px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-bottom:1px solid #eee;
  font-weight:600;
}

.invoice-btn{
  background:#f1f1f1;
  border:none;
  padding:6px 14px;
  border-radius:20px;
  font-weight:600;
  cursor:pointer;
}
.invoice-btn:hover{background:#e2e2e2}

/* ---------- TABLE ---------- */
table{width:100%;border-collapse:collapse}
th{
  background:#fafafa;
  padding:14px;
  border-bottom:1px solid #e5e5e5;
}
td{
  padding:14px;
  text-align:center;
  border-bottom:1px solid #eee;
}

/* ---------- EMPTY ---------- */
.empty{
  background:#fff;
  padding:60px;
  border-radius:14px;
  text-align:center;
  color:#777;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* ---------- FOOTER ---------- */
footer{
  background:#0b0b0b;
  color:#bbb;
  text-align:center;
  padding:22px;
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
    <a href="cart.php" class="nav-link">🛒 Cart</a>
    <a href="customer.php" class="nav-link">Dashboard</a>
    <a href="Logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<div class="page-header">
  <h2>My Bookings</h2>
  <p>Search & filter your booking history</p>
</div>

<!-- FILTER BAR -->
<div class="filters">
  <input type="text" id="searchInput" placeholder="Search by item or booking ID">

  <select id="statusFilter">
    <option value="">All Status</option>
    <option value="success">Success</option>
    <option value="pending">Pending</option>
    <option value="failed">Failed</option>
  </select>

  <select id="paymentFilter">
    <option value="">All Payments</option>
    <option value="upi">UPI</option>
    <option value="card">Card</option>
    <option value="cash">Cash</option>
  </select>

  <button id="searchBtn">Search</button>
</div>

<main>
<div class="container">

<?php
if ($result->num_rows === 0) {
    echo "<div class='empty'>No bookings found 🛒</div>";
} else {

$currentRef = null;

while ($row = $result->fetch_assoc()) {

    if ($currentRef !== $row['booking_ref']) {

        if ($currentRef !== null) echo "</tbody></table></div>";

        $currentRef = $row['booking_ref'];

        echo "
        <div class='booking-card' data-booking='{$currentRef}'>
          <div class='booking-header'>
            Booking ID: {$currentRef}
            <button class='invoice-btn' onclick='downloadInvoice(this)'>Download Invoice</button>
          </div>
          <table>
            <tr>
              <th>Item</th>
              <th>Price</th>
              <th>Qty</th>
              <th>Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
            <tbody>";
    }

    $total = $row['price'] * $row['quantity'];
    $date = $row['payment_date'] ? date("d M Y", strtotime($row['payment_date'])) : "—";

    echo "
      <tr data-item='{$row['item_name']}'
          data-status='{$row['payment_status']}'
          data-payment='{$row['payment_method']}'>
        <td>{$row['item_name']}</td>
        <td>₹{$row['price']}</td>
        <td>{$row['quantity']}</td>
        <td>₹{$total}</td>
        <td>{$row['payment_method']}</td>
        <td>{$row['payment_status']}</td>
        <td>{$date}</td>
      </tr>";
}

echo "</tbody></table></div>";
}
?>

</div>
</main>

<footer>
© 2025 Glow Byte | All Rights Reserved
</footer>

<!-- ---------- SEARCH & FILTER SCRIPT (FIXED) ---------- -->
<script>
const searchInput   = document.getElementById("searchInput");
const statusFilter  = document.getElementById("statusFilter");
const paymentFilter = document.getElementById("paymentFilter");
const searchBtn     = document.getElementById("searchBtn");

function filterBookings(){
  const search  = searchInput.value.toLowerCase().trim();
  const status  = statusFilter.value.toLowerCase();
  const payment = paymentFilter.value.toLowerCase();

  document.querySelectorAll(".booking-card").forEach(card => {
    let cardHasVisibleRow = false;
    const bookingId = card.dataset.booking.toLowerCase();

    const rows = card.querySelectorAll("tbody tr");

    rows.forEach(row => {
      row.style.display = "";

      const item       = row.dataset.item.toLowerCase();
      const rowStatus  = row.dataset.status.toLowerCase();
      const rowPayment = row.dataset.payment.toLowerCase();

      const matchesSearch =
        !search || item.includes(search) || bookingId.includes(search);

      const matchesStatus =
        !status || rowStatus === status;

      const matchesPayment =
        !payment || rowPayment === payment;

      if (matchesSearch && matchesStatus && matchesPayment) {
        row.style.display = "";
        cardHasVisibleRow = true;
      } else {
        row.style.display = "none";
      }
    });

    card.style.display = cardHasVisibleRow ? "" : "none";
  });
}

searchBtn.addEventListener("click", filterBookings);
searchInput.addEventListener("keydown", e=>{
  if(e.key === "Enter") filterBookings();
});
statusFilter.addEventListener("change", filterBookings);
paymentFilter.addEventListener("change", filterBookings);
</script>

<!-- ---------- INVOICE SCRIPT ---------- -->
<script>
function downloadInvoice(btn){
  const card = btn.closest('.booking-card').cloneNode(true);
  card.querySelector('.invoice-btn').remove();

  const win = window.open('', '', 'width=900,height=650');
  win.document.write(`
    <html>
    <head><title>Invoice</title></head>
    <body>${card.innerHTML}</body>
    </html>
  `);
  win.document.close();
  win.print();
}
</script>

</body>
</html>
