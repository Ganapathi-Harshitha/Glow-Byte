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

$result = $conn->query("
SELECT tp.post_id, tp.title, tp.image, tp.caption,
(SELECT COUNT(*) FROM trend_likes WHERE post_id = tp.post_id) AS likes,
(SELECT COUNT(*) FROM trend_likes WHERE post_id = tp.post_id AND cid = $cid) AS liked
FROM trend_posts tp
ORDER BY tp.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trend Feed - Glow Byte</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}

body{
  font-family:'Poppins',sans-serif;
  background:#f6f7f9;
  color:#333;
  display:flex;
  flex-direction:column;
  padding-top:78px; /* ✅ space for fixed header */
}

/* ---------- FIXED HEADER ---------- */
header{
  position:fixed;      /* 🔥 always visible */
  top:0;
  left:0;
  width:100%;
  background:#ff007f;
  padding:15px 40px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  z-index:2000;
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
  color:white;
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
  background:#ffffff;
  border-bottom:1px solid #e5e5e5;
}

.page-header h2{font-size:32px;font-weight:700}
.page-header p{color:#666;margin-top:6px}

/* ---------- FEED ---------- */
.feed{
  max-width:520px;
  margin:30px auto;
  padding:0 15px;
  flex:1;
}

.post{
  background:#fff;
  border-radius:16px;
  box-shadow:0 10px 30px rgba(0,0,0,0.08);
  margin-bottom:30px;
  overflow:hidden;
  position:relative;
}

/* ---------- POST HEADER ---------- */
.post-header{
  padding:14px 16px;
  font-weight:600;
  border-bottom:1px solid #eee;
}

/* ---------- IMAGE ---------- */
.post img{
  width:100%;
  display:block;
  cursor:pointer;
}

/* ---------- CAPTION ---------- */
.post p{
  padding:12px 16px;
  font-size:14px;
  color:#555;
}

/* ---------- ACTION BAR ---------- */
.actions{
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 16px 14px;
}

.like-btn{
  font-weight:600;
  cursor:pointer;
  color:#555;
  display:flex;
  align-items:center;
  gap:6px;
  user-select:none;
}

.like-btn.liked{
  color:#ff007f;
}

/* ---------- HEART ANIMATION ---------- */
.heart{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%) scale(1);
  font-size:80px;
  opacity:0;
  pointer-events:none;
  transition:transform .4s ease, opacity .4s ease;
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
    <a href="logout.php" class="logout-btn">Log Out</a>
  </div>
</header>

<div class="page-header">
  <h2>Trend Feed</h2>
  <p>Latest makeup, fashion & styling inspirations</p>
</div>

<div class="feed">
<?php while($row = $result->fetch_assoc()): ?>
  <div class="post">

    <div class="post-header">
      <?= htmlspecialchars($row['title']) ?>
    </div>

    <img src="<?= htmlspecialchars($row['image']) ?>"
         ondblclick="doubleTapLike(this, <?= $row['post_id'] ?>)">

    <p><?= htmlspecialchars($row['caption']) ?></p>

    <div class="actions">
      <div class="like-btn <?= $row['liked'] ? 'liked' : '' ?>"
           data-id="<?= $row['post_id'] ?>"
           onclick="toggleLike(this)">
        ❤️ <span><?= $row['likes'] ?></span>
      </div>
    </div>

    <div class="heart">❤️</div>
  </div>
<?php endwhile; ?>
</div>

<footer>
  © 2025 Glow Byte | Trend Feed
</footer>

<script>
function toggleLike(el){
  const postId = el.dataset.id;

  fetch("like_post.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "post_id=" + postId
  })
  .then(res => res.json())
  .then(data => {
    if(!data) return;
    el.classList.toggle("liked", data.liked);
    el.querySelector("span").innerText = data.likes;
  });
}

function doubleTapLike(img, postId){
  const btn = document.querySelector(`.like-btn[data-id='${postId}']`);
  if (!btn.classList.contains("liked")) {
    toggleLike(btn);
  }

  const heart = img.parentElement.querySelector(".heart");
  heart.style.opacity = "1";
  heart.style.transform = "translate(-50%,-50%) scale(1.3)";

  setTimeout(() => {
    heart.style.opacity = "0";
    heart.style.transform = "translate(-50%,-50%) scale(2)";
  }, 300);
}
</script>

</body>
</html>
