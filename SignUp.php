<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) {
    die("Connection failed");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name   = $_POST['fullname'];
    $email  = $_POST['email'];
    $number = $_POST['phone'];
    $pass   = $_POST['password'];
    $cpass  = $_POST['confirm_password'];

    // Password match check
    if ($pass !== $cpass) {
        echo "<script>
                alert('Passwords do not match');
                window.history.back();
              </script>";
        exit();
    }

    // Insert data
    $stmt = $conn->prepare(
        "INSERT INTO customer (name, email, number, password) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $name, $email, $number, $pass);

    if ($stmt->execute()) {

        // ✅ Create session
        $_SESSION['cid']  = $stmt->insert_id;
        $_SESSION['name'] = $name;
        $_SESSION['role'] = "user";

        // ✅ Redirect
        header("Location: customer.php");
        exit();

    } else {
        echo "<script>
                alert('Email already exists');
                window.history.back();
              </script>";
        exit();
    }
}
?>
