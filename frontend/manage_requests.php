<?php
require '../backend/db.php';
session_start();

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

$result = $conn->query("SELECT bookings.*, users.name AS user_name, packages.name AS package_name FROM bookings 
                        JOIN users ON bookings.user_id = users.id 
                        JOIN packages ON bookings.package_id = packages.id
                        ORDER BY bookings.event_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests - Dream Weavers</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        header { background: #1e90ff; color: white; padding: 1rem; text-align: center; font-size: 1.5rem; }
        .dashboard { padding: 2rem; }
        .table-wrapper { background: white; padding: 1rem; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ddd; padding: 0.75rem; text-align: left; }
        th { background: #f9f9f9; }
        .action-btns a { margin-right: 0.5rem; color: white; padding: 0.4rem 0.8rem; border-radius: 4px; text-decoration: none; }
        .edit-btn { background: #28a745; }
        .delete-btn { background: #dc3545; }
    </style>
</head>
<body>
    <header>
        <h1>Manage User Requests</h1>
    </header>

    <div class="dashboard">
        <div class="table-wrapper">
            <h2>All Booking Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Package</th>
                        <th>Event Date</th>
                        <th>Guests</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['user_name']) ?></td>
                            <td><?= htmlspecialchars($row['package_name']) ?></td>
                            <td><?= htmlspecialchars($row['event_date']) ?></td>
                            <td><?= $row['guest_count'] ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                            <td class="action-btns">
                                <a href="edit_request.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                                <a href="delete_request.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this request?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
