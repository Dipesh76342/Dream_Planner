<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Payment - Dream Weavers</title>
    <link rel="stylesheet" href="../frontend/styles.css">
</head>
<?php include('header.php'); ?>
<body>
    <h2>Confirm Payment</h2>
    <form method="POST" action="process_payment.php">
        <label>Card Number</label>
        <input type="text" name="card_number" required>

        <label>Expiry Date</label>
        <input type="month" name="expiry_date" required>

        <label>CVV</label>
        <input type="text" name="cvv" required>

        <button type="submit">Pay Now</button>
    </form>
</body>
<?php include('footer.php'); ?>
</html>


