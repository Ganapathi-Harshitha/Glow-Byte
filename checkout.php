<?php
include "db.php";

$cid = $_SESSION['cid'];

/* Get cart items */
$cart = $conn->query("SELECT * FROM cart WHERE cid=$cid");

if ($cart->num_rows == 0) {
    die("Cart Empty");
}

/* Calculate total */
$total = 0;
while ($c = $cart->fetch_assoc()) {
    $total += $c['price'] * $c['quantity'];
}

/* Create order */
$order_ref = "GB-" . time();

$stmt = $conn->prepare("
    INSERT INTO orders (cid, order_ref, total_amount)
    VALUES (?, ?, ?)
");
$stmt->bind_param("isi", $cid, $order_ref, $total);
$stmt->execute();

$order_id = $stmt->insert_id;

/* Insert order items */
$cart->data_seek(0);
while ($c = $cart->fetch_assoc()) {
    $item = $conn->prepare("
        INSERT INTO order_items (order_id, item_name, price, quantity)
        VALUES (?, ?, ?, ?)
    ");
    $item->bind_param(
        "isii",
        $order_id,
        $c['item_name'],
        $c['price'],
        $c['quantity']
    );
    $item->execute();
}

/* Clear cart */
$conn->query("DELETE FROM cart WHERE cid=$cid");

/* Go to payment */
header("Location: payment.php?order_id=$order_id");
exit();
