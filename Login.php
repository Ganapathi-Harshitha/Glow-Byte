<?php
session_start();

/* ---------- DEBUG (REMOVE IN PRODUCTION) ---------- */
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ---------- DB CONNECTION ---------- */
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Database connection failed");
}

/* ---------- VALIDATE INPUT ---------- */
if (!isset($_POST['email'], $_POST['password'], $_POST['role'])) {
    die("Invalid request");
}

$email = trim($_POST['email']);
$password = $_POST['password'];
$role = $_POST['role'];

/* ---------- USER LOGIN ---------- */
if ($role === "user") {

    $stmt = $conn->prepare("SELECT cid, name, password FROM customer WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        // ✅ SUPPORT BOTH HASHED & PLAIN PASSWORDS
        if (
            $password === $row['password'] ||
            password_verify($password, $row['password'])
        ) {
            $_SESSION['cid'] = $row['cid'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = "user";

            header("Location: customer.php");
            exit();
        }
    }

    echo "<script>alert('Invalid User Credentials'); window.location='Login.html';</script>";
    exit();
}

/* ---------- ADMIN LOGIN ---------- */
elseif ($role === "admin") {

    $stmt = $conn->prepare("SELECT aid, name, password FROM admin WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {

        if (
            $password === $row['password'] ||
            password_verify($password, $row['password'])
        ) {
            $_SESSION['aid'] = $row['aid'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = "admin";

            header("Location: admin.php");
            exit();
        }
    }

    echo "<script>alert('Invalid Admin Credentials'); window.location='Login.html';</script>";
    exit();
}

/* ---------- INVALID ROLE ---------- */
else {
    echo "<script>alert('Please select a role'); window.location='Login.html';</script>";
    exit();
}
?>
