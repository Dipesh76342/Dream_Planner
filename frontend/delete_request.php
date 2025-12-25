<?php
require '../backend/db.php';
session_start();

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Delete from bookings table
    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: manage_requests.php?deleted=1");
        exit();
    } else {
        echo "Error deleting request: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Invalid ID.";
}
?>
