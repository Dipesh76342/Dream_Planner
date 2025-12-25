<?php
require '../backend/db.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Packages</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; }
        header { background: #1e90ff; color: white; padding: 1rem; text-align: center; }
        .container { padding: 2rem; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 0.75rem; text-align: left; }
        th { background: #f9f9f9; }
        .action-btns a { margin-right: 0.5rem; color: white; padding: 0.4rem 0.8rem; border-radius: 4px; text-decoration: none; }
        .edit-btn { background: #28a745; }
        .delete-btn { background: #dc3545; }
        .btn { background: #007bff; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; margin-bottom: 1rem; display: inline-block; }
    </style>
</head>
<body>
    <header>Manage Packages</header>
    <div class="container">
        <a href="add_package.php" class="btn">Add Package</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Title</th><th>Description</th><th>Price</th><th>Capacity</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM packages");
                while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>$<?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['capacity'] ?></td>
                    <td class="action-btns">
                        <a href="edit_package.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                        <a href="delete_package.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this package?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
