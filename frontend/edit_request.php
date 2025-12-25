<?php
require '../backend/db.php';
session_start();

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

// Get request by ID
if (!isset($_GET['id'])) {
    echo "Missing ID";
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM bookings WHERE id = $id");
$request = mysqli_fetch_assoc($result);

if (!$request) {
    echo "Request not found.";
    exit();
}

// Update request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_date = $_POST['event_date'];
    $guest_count = intval($_POST['guest_count']);
    $status = $_POST['status'];
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $food = $_POST['food_preference'];

    $update = $conn->prepare("UPDATE bookings SET event_date=?, guest_count=?, location=?, food_preference=?, status=? WHERE id=?");
    $update->bind_param("sisssi", $event_date, $guest_count, $location, $food, $status, $id);

    if ($update->execute()) {
        header("Location: manage_requests.php?updated=1");
        exit();
    } else {
        $error = "Failed to update request.";
    }

    $update->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking Request</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        header { background: #1e90ff; color: white; padding: 1rem; text-align: center; font-size: 1.5rem; }
        .container { padding: 2rem; max-width: 600px; margin: auto; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        label { display: block; margin-bottom: 0.5rem; margin-top: 1rem; }
        input, select { width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #ccc; border-radius: 4px; }
        .btn { background: #28a745; color: white; padding: 0.5rem 1rem; text-decoration: none; border: none; border-radius: 4px; }
        .error { color: red; }
    </style>
</head>
<body>
    <header>Edit Booking Request</header>
    <div class="container">
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <label>Event Date</label>
            <input type="date" name="event_date" value="<?= $request['event_date'] ?>" required>

            <label>Guest Count</label>
            <input type="number" name="guest_count" min="1" value="<?= $request['guest_count'] ?>" required>

            <label>Location</label>
            <input type="text" name="location" value="<?= htmlspecialchars($request['location']) ?>" required>

            <label>Food Preference</label>
            <select name="food_preference" required>
                <option value="Veg" <?= $request['food_preference'] === 'Veg' ? 'selected' : '' ?>>Veg</option>
                <option value="NonVeg" <?= $request['food_preference'] === 'NonVeg' ? 'selected' : '' ?>>NonVeg</option>
                <option value="Both" <?= $request['food_preference'] === 'Both' ? 'selected' : '' ?>>Both</option>
            </select>

            <label>Status</label>
            <select name="status" required>
                <option value="pending" <?= $request['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="confirmed" <?= $request['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                <option value="cancelled" <?= $request['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>

            <button type="submit" class="btn">Update Request</button>
        </form>
    </div>
</body>
</html>
