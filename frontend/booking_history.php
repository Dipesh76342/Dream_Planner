<?php
session_start();
require '../backend/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT name, email FROM users WHERE id='$user_id'");
$user = $result->fetch_assoc();

// Fetch full booking details
$bookings = $conn->query("
    SELECT b.id, p.name AS package_name, b.groom_name, b.bride_name, b.event_date, 
           b.guest_count, b.food_preference, b.location, b.status 
    FROM bookings b 
    JOIN packages p ON b.package_id = p.id 
    WHERE b.user_id='$user_id'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking History - Dream Weavers</title>
    <link rel="stylesheet" href="../frontend/styles.css">
    <style>
        .main-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            max-width: 1000px;
            width: 100%;
            text-align: center;
            overflow-x: auto;
        }

        table.dashboard-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table.dashboard-table th,
        table.dashboard-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
            white-space: nowrap;
        }

        table.dashboard-table th {
            background-color: #f9f9f9;
        }

        table.dashboard-table a {
            color: #007bff;
            text-decoration: none;
        }

        table.dashboard-table a:hover {
            text-decoration: underline;
        }

        h2, h3 {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="packages.php">Wedding Packages</a>
            <a href="booking_history.php">Booking History</a>
            <a href="../backend/logout.php">Logout</a>
        </nav>
    </header>

    <main class="main-wrapper">
        <div class="form-container">
            <h2>Hello, <?= htmlspecialchars($user['name']); ?></h2>
            <h3>Your Booking History</h3>

            <?php if ($bookings->num_rows > 0): ?>
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Groom</th>
                            <th>Bride</th>
                            <th>Event Date</th>
                            <th>Guests</th>
                            <th>Food</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['package_name']); ?></td>
                                <td><?= htmlspecialchars($row['groom_name']); ?></td>
                                <td><?= htmlspecialchars($row['bride_name']); ?></td>
                                <td><?= htmlspecialchars($row['event_date']); ?></td>
                                <td><?= htmlspecialchars($row['guest_count']); ?></td>
                                <td><?= htmlspecialchars($row['food_preference']); ?></td>
                                <td><?= htmlspecialchars($row['location']); ?></td>
                                <td><?= htmlspecialchars($row['status']); ?></td>
                                <td>
                                    <a href="edit_booking.php?id=<?= $row['id']; ?>">Edit</a> |
                                    <a href="delete_booking.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>You have no bookings yet.</p>
            <?php endif; ?>
        </div>
    </main>

    <?php include('footer.php'); ?>
</body>
</html>
