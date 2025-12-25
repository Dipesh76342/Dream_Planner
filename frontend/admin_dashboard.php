<?php
session_start();
require '../backend/db.php';

// Ensure only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../frontend/login.php");
    exit();
}

// Dynamic totals
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_packages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM packages"))['total'];
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];
$total_messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dream Weavers</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        header { background: #1e90ff; color: white; padding: 1rem; text-align: center; font-size: 1.5rem; }
        .dashboard { padding: 2rem; }
        .cards { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .card { background: white; padding: 1.5rem; border-radius: 8px; flex: 1; min-width: 200px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card h3 { margin-bottom: 0.5rem; }
        .card p { font-size: 1.2rem; font-weight: bold; }
        .links { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .links a { background: #007bff; color: white; padding: 0.75rem 1.5rem; border-radius: 5px; text-decoration: none; }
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
        <nav>
            <a href="index.php">Home</a>
            <a href="packages.php">Wedding Packages</a>
            <a href="contact.php">Contact Us</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="user_dashboard.php">Dashboard</a>
                <a href="../backend/logout.php">Logout</a>
            <?php else: ?>
                <a href="signup.php">Create Account</a>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <h1>Admin Dashboard - Dream Weavers</h1>
    <div class="dashboard">

        <div class="cards">
            <div class="card">
                <h3>Total Users</h3>
                <p><?= $total_users ?></p>
            </div>
            <div class="card">
                <h3>Total Packages</h3>
                <p><?= $total_packages ?></p>
            </div>
            <div class="card">
                <h3>User Requests</h3>
                <p><?= $total_requests ?></p>
            </div>
            <div class="card">
                <h3>Messages</h3>
                <p><?= $total_messages ?></p>
            </div>
        </div>

        <div class="links">
            <a href="manage_users.php">Manage Users</a>
            <a href="manage_packages.php">Manage Packages</a>
            <a href="manage_requests.php">View Requests</a>
            <a href="manage_messages.php">View Messages</a>
        </div>

        <div class="table-wrapper">
            <h2>Quick View: Recent Users</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC LIMIT 5");
                    while($user = mysqli_fetch_assoc($users)):
                    ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= $user['name'] ?></td>
                        <td><?= $user['email'] ?></td>
                        <td><?= ucfirst($user['role']) ?></td>
                        <td class="action-btns">
                            <a href="edit_user.php?id=<?= $user['id'] ?>" class="edit-btn">Edit</a>
                            <a href="delete_users.php?id=<?= $user['id'] ?>" class="delete-btn" onclick="return confirm('Delete user?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
<?php include('footer.php'); ?>
</html>
