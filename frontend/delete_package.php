<?php
session_start();
require '../backend/db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM packages WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        header("Location: manage_packages.php?deleted=1");
        exit();
    } else {
        echo "Error deleting package: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
