<?php
session_start();
require '../backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$booking_id) {
    die("Invalid booking ID.");
}

// Fetch booking data
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die("Booking not found or access denied.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package_id = $_POST['package_id'];
    $groom_name = $_POST['groom_name'];
    $bride_name = $_POST['bride_name'];
    $event_date = $_POST['event_date'];
    $guest_count = $_POST['guest_count'];
    $food_preference = $_POST['food_preference'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("UPDATE bookings 
        SET package_id = ?, groom_name = ?, bride_name = ?, event_date = ?, guest_count = ?, food_preference = ?, location = ?
        WHERE id = ? AND user_id = ?");
    $stmt->bind_param("isssissii", $package_id, $groom_name, $bride_name, $event_date, $guest_count, $food_preference, $location, $booking_id, $user_id);
    $stmt->execute();

    header("Location: booking_history.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <link rel="stylesheet" href="../frontend/styles.css">
</head>
<body>
<div class="form-container">
    <h2>Edit Wedding Booking</h2>
    <form method="POST">
        <label>Package</label>
        <select name="package_id" required>
            <option value="">-- Select Package --</option>
            <option value="1" <?= $booking['package_id'] == 1 ? 'selected' : '' ?>>Silver Wedding Package</option>
            <option value="2" <?= $booking['package_id'] == 2 ? 'selected' : '' ?>>Gold Wedding Package</option>
            <option value="3" <?= $booking['package_id'] == 3 ? 'selected' : '' ?>>Platinum Wedding Package</option>
        </select>

        <label>Groom's Name</label>
        <input type="text" name="groom_name" value="<?= htmlspecialchars($booking['groom_name']) ?>" required>

        <label>Bride's Name</label>
        <input type="text" name="bride_name" value="<?= htmlspecialchars($booking['bride_name']) ?>" required>

        <label>Event Date</label>
        <input type="date" name="event_date" value="<?= htmlspecialchars($booking['event_date']) ?>" required>

        <label>Number of Guests</label>
        <input type="number" name="guest_count" value="<?= htmlspecialchars($booking['guest_count']) ?>" required>

        <label>Food Preference</label>
        <select name="food_preference" required>
            <option value="">-- Select Food --</option>
            <option value="Vegetarian" <?= $booking['food_preference'] == 'Vegetarian' ? 'selected' : '' ?>>Vegetarian</option>
            <option value="Non-Vegetarian" <?= $booking['food_preference'] == 'Non-Vegetarian' ? 'selected' : '' ?>>Non-Vegetarian</option>
            <option value="Both" <?= $booking['food_preference'] == 'Both' ? 'selected' : '' ?>>Both</option>
        </select>

        <label>Location</label>
        <select name="location" required>
            <option value="">-- Select Location --</option>
            <option value="Kathmandu" <?= $booking['location'] == 'Kathmandu' ? 'selected' : '' ?>>Kathmandu</option>
            <option value="Pokhara" <?= $booking['location'] == 'Pokhara' ? 'selected' : '' ?>>Pokhara</option>
        </select>

        <br><br>
        <button type="submit">Update Booking</button>
    </form>
    <br>
    <a href="booking_history.php">Back to Booking History</a>
</div>
</body>
</html>
