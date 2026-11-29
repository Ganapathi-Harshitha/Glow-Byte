<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['cid'])) {
    echo json_encode(null);
    exit();
}

$conn = new mysqli("localhost","root","","project");

$cid = $_SESSION['cid'];
$post_id = intval($_POST['post_id']);

$check = $conn->query("
SELECT * FROM trend_likes WHERE post_id=$post_id AND cid=$cid
");

if ($check->num_rows == 0) {
    $conn->query("INSERT INTO trend_likes (post_id, cid) VALUES ($post_id, $cid)");
    $liked = true;
} else {
    $conn->query("DELETE FROM trend_likes WHERE post_id=$post_id AND cid=$cid");
    $liked = false;
}

$count = $conn->query("
SELECT COUNT(*) AS total FROM trend_likes WHERE post_id=$post_id
")->fetch_assoc()['total'];

echo json_encode([
  "liked" => $liked,
  "likes" => $count
]);
