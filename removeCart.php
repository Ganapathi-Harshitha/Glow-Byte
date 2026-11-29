<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project");

$cart_id = $_POST['cart_id'];

$stmt = $conn->prepare("DELETE FROM cart WHERE cart_id=?");
$stmt->bind_param("i", $cart_id);
$stmt->execute();

header("Location: cart.php");
exit();
?>
