<?php
session_start();
require '../backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Your Dream Wedding</title>
    <link rel="stylesheet" href="styles.css">
</head>
<?php include('header.php'); ?>
<body>
    <div class="main-wrapper">
        <div class="form-container">
            <h2>Wedding Booking</h2>
            <form method="POST" action="../backend/process_booking.php">
                <select name="package_id" required>
                    <option value="">-- Select Package --</option>
                    <option value="1">Silver Wedding Package</option>
                    <option value="2">Gold Wedding Package</option>
                    <option value="3">Platinum Wedding Package</option>
                </select>
                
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
                    <option value="">-- Select Food --</option>
                    <option value="Vegetarian">Vegetarian</option>
                    <option value="Non-Vegetarian">Non-Vegetarian</option>
                    <option value="Both">Both</option>
                </select>
                
                <label>Location
                    1.Kathmandu
                    2.Pokhara
                </label>
                <input type="text" name="location" required>

                <button type="submit">Confirm Booking</button>
            </form>
        </div>
    </div>
</body>
</html>
