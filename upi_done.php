<?php
session_start();

if (isset($_POST['amount'])) {
    $_SESSION['upi_success'] = true;
    $_SESSION['total_amount'] = (int)$_POST['amount'];
}
?>
