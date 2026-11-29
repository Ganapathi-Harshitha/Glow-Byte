<?php
session_start();

if (isset($_SESSION['upi_success'])) {
    unset($_SESSION['upi_success']);
    echo "success";
} else {
    echo "pending";
}
