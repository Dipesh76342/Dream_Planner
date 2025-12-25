<?php
require_once '../backend/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: manage_packages.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];

    $stmt = $conn->prepare("UPDATE packages SET name = ?, price = ?, capacity = ? WHERE id = ?");
    $stmt->bind_param("sdii", $name, $price, $capacity, $id);
    $stmt->execute();

    header("Location: manage_packages.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

if (!$package) {
    echo "Package not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Package</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 2rem; }
        form { max-width: 500px; background: white; padding: 2rem; border-radius: 8px; margin: auto; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, label { display: block; width: 100%; margin-bottom: 1rem; }
        input[type="text"], input[type="number"] { padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #28a745; color: white; padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #1e7e34; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Edit Package</h2>
    <form method="POST">
        <label for="name">Package Name:</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($package['name']) ?>" required>

        <label for="price">Price ($):</label>
        <input type="number" id="price" name="price" step="0.01" value="<?= htmlspecialchars($package['price']) ?>" required>

        <label for="capacity">Capacity:</label>
        <input type="number" id="capacity" name="capacity" value="<?= htmlspecialchars($package['capacity']) ?>" required>

        <button type="submit">Update Package</button>
    </form>
</body>
</html>
