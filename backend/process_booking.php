<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $package_id = $_POST['package_id'] ?? null;
    $groom_name = $_POST['groom_name'] ?? '';
    $bride_name = $_POST['bride_name'] ?? '';
    $event_date = $_POST['event_date'] ?? '';
    $guest_count = (int)($_POST['guest_count'] ?? 0);
    $location = $_POST['location'] ?? '';
    $food_preference = $_POST['food_preference'] ?? '';

    // Check for missing package_id
    if (!$package_id) {
        echo "<script>alert('Package not selected.'); window.location.href='../frontend/booking.php';</script>";
        exit();
    }

    // Prepared statement to fetch capacity
    $stmt1 = $conn->prepare("SELECT capacity FROM packages WHERE id = ?");
    $stmt1->bind_param("i", $package_id);
    $stmt1->execute();
    $result = $stmt1->get_result();

    if ($result && $result->num_rows > 0) {
        $package = $result->fetch_assoc();
        $max_capacity = (int)$package['capacity'];

        // Validate guest count
        if ($guest_count < 1 || $guest_count > $max_capacity) {
            echo "<script>alert('Invalid Guest Count! Must be between 1 and " . $max_capacity . ".'); window.location.href='../frontend/booking.php';</script>";
            $stmt1->close();
            $conn->close();
            exit();
        }

        $stmt1->close();

        // Insert booking using prepared statement
        $stmt2 = $conn->prepare("INSERT INTO bookings 
            (user_id, package_id, groom_name, bride_name, event_date, guest_count, location, food_preference, status, payment_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending')");
        $stmt2->bind_param("iisssiss", $user_id, $package_id, $groom_name, $bride_name, $event_date, $guest_count, $location, $food_preference);

        if ($stmt2->execute()) {
            echo "<script>alert('Booking Created Successfully!'); window.location.href='../frontend/packages.php';</script>";
        } else {
            echo "<script>alert('Booking Error: " . $stmt2->error . "');</script>";
        }
        $stmt2->close();
    } else {
        echo "<script>alert('Error: Package capacity not found. Please select a valid package.'); window.location.href='../frontend/booking.php';</script>";
        $stmt1->close();
    }

    $conn->close();
}
?>
