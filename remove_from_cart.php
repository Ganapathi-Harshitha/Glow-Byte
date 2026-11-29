<?php
session_start();

if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

if (!isset($_POST['cart_id'])) {
    header("Location: cart.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed");
}

$cart_id = $_POST['cart_id'];
$cid = $_SESSION['cid'];

/* Delete only the logged-in user's cart item */
$stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ? AND cid = ?");
$stmt->bind_param("ii", $cart_id, $cid);

$stmt->execute();

$stmt->close();
$conn->close();

/* Redirect back to cart */
header("Location: cart.php");
exit();
?>
