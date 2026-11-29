<?php
session_start();

/* LOGIN CHECK */
if (!isset($_SESSION['cid'])) {
    header("Location: Login.html");
    exit();
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* VALIDATE POST DATA */
if (
    !isset($_POST['product_name']) ||
    !isset($_POST['price']) ||
    !isset($_POST['quantity'])
) {
    die("ERROR: Product data missing.");
}

/* FETCH DATA */
$cid          = $_SESSION['cid'];
$product_name = trim($_POST['product_name']);  // ✅ FIXED
$price        = (int)$_POST['price'];
$quantity     = (int)$_POST['quantity'];

/* CHECK IF ITEM ALREADY EXISTS */
$check = $conn->prepare(
    "SELECT cart_id, quantity 
     FROM cart 
     WHERE cid = ? AND product_name = ?"
);
$check->bind_param("is", $cid, $product_name);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {

    /* UPDATE QUANTITY */
    $row = $result->fetch_assoc();
    $newQty = $row['quantity'] + $quantity;

    $update = $conn->prepare(
        "UPDATE cart SET quantity = ? WHERE cart_id = ?"
    );
    $update->bind_param("ii", $newQty, $row['cart_id']);
    $update->execute();

} else {

    /* INSERT NEW ITEM */
    $insert = $conn->prepare(
        "INSERT INTO cart (cid, product_name, price, quantity)
         VALUES (?, ?, ?, ?)"
    );
    $insert->bind_param("isii", $cid, $product_name, $price, $quantity);
    $insert->execute();
}

/* REDIRECT */
header("Location: cart.php");
exit();
?>
