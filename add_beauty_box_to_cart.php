<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

if (!isset($_POST['products']) || count($_POST['products']) == 0) {
    header("Location: beauty_box.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed");
}

$cid = $_SESSION['cid'];
$product_ids = $_POST['products'];

/* Calculate total price of selected beauty box items */
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$query = "SELECT SUM(price) AS total FROM beauty_box WHERE product_id IN ($placeholders)";
$stmt = $conn->prepare($query);

$types = str_repeat('i', count($product_ids));
$stmt->bind_param($types, ...$product_ids);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

$total_price = $result['total'];

/* Insert Beauty Box as ONE cart item */
$product_name = "Customized Beauty Box";
$quantity = 1;

$insert = $conn->prepare("
    INSERT INTO cart (cid, product_name, price, quantity)
    VALUES (?, ?, ?, ?)
");
$insert->bind_param("isii", $cid, $product_name, $total_price, $quantity);
$insert->execute();

/* Redirect to cart */
header("Location: cart.php");
exit();
