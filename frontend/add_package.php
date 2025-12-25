<?php
// Include your database connection file
require_once '../backend/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];

    $stmt = $conn->prepare("INSERT INTO packages (name, price, capacity) VALUES (?, ?, ?)");
    $stmt->bind_param("sdi", $name, $price, $capacity);
    $stmt->execute();

    header("Location: manage_packages.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Package</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 2rem; }
        form { max-width: 500px; background: white; padding: 2rem; border-radius: 8px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, label { display: block; width: 100%; margin-bottom: 1rem; }
        input[type="text"], input[type="number"] { padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #007bff; color: white; padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Add Package</h2>
    <form method="POST">
        <label for="name">Package Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="price">Price ($):</label>
        <input type="number" id="price" name="price" step="0.01" required>

        <label for="capacity">Capacity:</label>
        <input type="number" id="capacity" name="capacity" required>

        <button type="submit">Add Package</button>
    </form>
</body>
</html>
