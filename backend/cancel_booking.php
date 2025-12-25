<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

$booking_id = $_GET['id'];

$sql = "DELETE FROM bookings WHERE id='$booking_id' AND user_id='{$_SESSION['user_id']}'";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Booking Cancelled Successfully!'); window.location.href='../frontend/user_dashboard.php';</script>";
} else {
    echo "<script>alert('Error: " . $conn->error . "');</script>";
}
?>
