<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

$booking_id = $_GET['id'];
$result = $conn->query("SELECT * FROM bookings WHERE id='$booking_id'");
$booking = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Booking - Dream Weavers</title>
    <link rel="stylesheet" href="../frontend/styles.css">
</head>
<body>
    <h2>Edit Booking Details</h2>
    <form method="POST" action="process_booking.php">
        <input type="hidden" name="booking_id" value="<?= $booking_id; ?>">

        <label>Groom's Name</label>
        <input type="text" name="groom_name" value="<?= htmlspecialchars($booking['groom_name']); ?>" required>

        <label>Bride's Name</label>
        <input type="text" name="bride_name" value="<?= htmlspecialchars($booking['bride_name']); ?>" required>

        <label>Event Date</label>
        <input type="date" name="event_date" value="<?= htmlspecialchars($booking['event_date']); ?>" required>

        <label>Guest Count</label>
        <input type="number" name="guest_count" value="<?= htmlspecialchars($booking['guest_count']); ?>" required>

        <button type="submit">Update Booking</button>
    </form>
</body>
</html>
