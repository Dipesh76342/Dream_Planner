<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Your Event - Dream Weavers</title>
    <link rel="stylesheet" href="../frontend/styles.css">
</head>
<?php include('header.php'); ?>
<body>
    <h2>Book Your Wedding</h2>
    <form method="POST" action="process_booking.php">
        <label>Groom's Name</label>
        <input type="text" name="groom_name" required>

        <label>Bride's Name</label>
        <input type="text" name="bride_name" required>

        <label>Event Date</label>
        <input type="date" name="event_date" required>

        <label>Number of Guests</label>
        <input type="number" name="guest_count" required>

        <label>Food Preference</label>
        <select name="food_preference" required>
            <option value="Vegetarian">Vegetarian</option>
            <option value="Non-Vegetarian">Non-Vegetarian</option>
            <option value="Both">Both</option>
        </select>

        <label>Location</label>
        <input type="text" name="location" required>

        <button type="submit">Confirm Booking</button>
    </form>
</body>
<?php include('footer.php'); ?>
</html>


