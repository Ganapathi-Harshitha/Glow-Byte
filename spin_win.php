<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Spin & Win – Glow Byte</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
  font-family:'Poppins',sans-serif;
  background:#f6f7f9;
  color:#333;
}

/* ---------- HEADER ---------- */
header{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  background:#ff007f;
  padding:15px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  z-index:1000;
}

.header-left{
  display:flex;
  align-items:center;
  gap:10px;
}

.header-left h1{
  color:#fff;
  font-size:24px;
  font-weight:700;
}

.portal-text{
  font-size:13px;
  color:rgba(255,255,255,0.9);
}

.header-right{
  display:flex;
  align-items:center;
  gap:30px;
}

.nav-link,
.logout-btn{
  color:#fff;
  text-decoration:none;
  font-weight:600;
  display:flex;
  align-items:center;
  line-height:1;
}

.nav-link{gap:6px}

.logout-btn{
  background:rgba(255,255,255,0.15);
  padding:8px 14px;
  border-radius:8px;
}

/* ---------- PAGE HEADER ---------- */
.page-header{
  margin-top:78px;
  background:#fff;
  padding:40px 20px;
  text-align:center;
  border-bottom:1px solid #e5e5e5;
}

.page-header h2{
  font-size:32px;
  font-weight:700;
}

.page-header p{
  margin-top:6px;
  color:#666;
}

/* ---------- SPIN SECTION ---------- */
.spin-container{
  display:flex;
  flex-direction:column;
  align-items:center;
  padding:50px 20px 30px;
}

/* ---------- WHEEL ---------- */
.wheel-container{
  position:relative;
  width:360px;
  height:360px;
  margin-bottom:30px;
}

.wheel{
  width:100%;
  height:100%;
  border-radius:50%;
  border:10px solid #ff007f;
  background:conic-gradient(
    #f8bbd0 0deg 45deg,
    #bbdefb 45deg 90deg,
    #c8e6c9 90deg 135deg,
    #ffe0b2 135deg 180deg,
    #e1bee7 180deg 225deg,
    #b2dfdb 225deg 270deg,
    #ffccbc 270deg 315deg,
    #dcedc8 315deg 360deg
  );
  transition:transform 4s cubic-bezier(.17,.67,.2,1);
}

.pointer{
  position:absolute;
  top:-14px;
  left:50%;
  transform:translateX(-50%);
  width:0;
  height:0;
  border-left:14px solid transparent;
  border-right:14px solid transparent;
  border-bottom:26px solid #ff007f;
}

/* ---------- BUTTON ---------- */
button{
  background:#ff007f;
  color:white;
  border:none;
  padding:14px 34px;
  border-radius:10px;
  font-size:16px;
  font-weight:600;
  cursor:pointer;
  transition:0.3s;
}

button:hover{
  background:#e60072;
}

.note{
  margin-top:15px;
  font-size:13px;
  color:#777;
  font-weight:500;
}

/* ---------- POPUP ---------- */
.popup{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,0.6);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:2000;
}

.popup-box{
  background:white;
  padding:35px 40px;
  border-radius:16px;
  text-align:center;
  animation:pop 0.4s ease;
  max-width:320px;
}

.popup-box h2{
  color:#ff007f;
  margin-bottom:10px;
}

.popup-box p{
  color:#555;
  margin-bottom:20px;
}

@keyframes pop{
  from{transform:scale(0.6);opacity:0}
  to{transform:scale(1);opacity:1}
}

/* ---------- CONFETTI ---------- */
.confetti{
  position:absolute;
  width:8px;
  height:8px;
  animation:fall 2s linear forwards;
}

@keyframes fall{
  to{transform:translateY(700px) rotate(360deg);opacity:0}
}

/* ---------- FOOTER ---------- */
footer{
  background:#0b0b0b;
  color:#bbb;
  text-align:center;
  padding:22px;
  font-size:13px;
  margin-top:40px;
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
    <a href="logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<div class="page-header">
  <h2>Spin & Win</h2>
  <p>Try your luck and unlock exclusive discounts</p>
</div>

<div class="spin-container">

  <div class="wheel-container">
    <div class="pointer"></div>
    <div id="wheel" class="wheel"></div>
  </div>

  <button onclick="spinWheel()">Spin Now</button>
  <div class="note">*Valid at Glow Byte offline store only</div>

</div>

<!-- POPUP -->
<div id="popup" class="popup">
  <div class="popup-box">
    <h2 id="popupText"></h2>
    <p>Show this screen at the store to redeem 🎉</p>
    <button onclick="closePopup()">OK</button>
  </div>
</div>

<footer>
  © 2025 Glow Byte | Spin & Win
</footer>

<script>
let spinning = false;
const discounts = [5,10,15,20,25,30,35,40];

function spinWheel(){
  if(spinning) return;
  spinning = true;

  const wheel = document.getElementById("wheel");
  const popup = document.getElementById("popup");
  const popupText = document.getElementById("popupText");

  const index = Math.floor(Math.random() * discounts.length);
  const discount = discounts[index];

  const rotation = 360 * 5 + index * 45 + 22.5;
  wheel.style.transform = `rotate(${rotation}deg)`;

  setTimeout(()=>{
    popupText.innerHTML = `🎉 You won <b>${discount}% OFF</b>`;
    popup.style.display = "flex";
    blastConfetti();
    spinning = false;
  },4000);
}

function closePopup(){
  document.getElementById("popup").style.display="none";
}

function blastConfetti(){
  for(let i=0;i<40;i++){
    const c = document.createElement("div");
    c.className="confetti";
    c.style.left=Math.random()*window.innerWidth+"px";
    c.style.top="-10px";
    c.style.backgroundColor=`hsl(${Math.random()*360},90%,60%)`;
    document.body.appendChild(c);
    setTimeout(()=>c.remove(),2000);
  }
}
</script>

</body>
</html>
