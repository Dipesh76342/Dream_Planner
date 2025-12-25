<!-- user_dashboard.php -->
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


?>

<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Dream Weavers</title>
    <link rel="stylesheet" href="../frontend/styles.css">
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
            <h2>Welcome, <?= htmlspecialchars($user['name']); ?>!</h2>
            <h3>Your Profile</h3>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
            <p><a href="change_password.php">Change Password</a></p>
        </div>
    </main>
</body>
<?php include('footer.php'); ?>
</html>

