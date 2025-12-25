<?php
// Connect to the database
require '../backend/db.php';

// Fetch all packages from the database
$result = $conn->query("SELECT * FROM packages");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wedding Packages - Dream Weavers</title>
    <link rel="stylesheet" href="frontend/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            margin-top: 30px;
            font-size: 32px;
            color: #333;
        }

        .packages-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 40px;
        }

        .package-card {
            background: white;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .package-card:hover {
            transform: translateY(-5px);
        }

        .package-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .package-card h3 {
            margin: 15px 0 10px;
            font-size: 20px;
            color: #222;
        }

        .package-card p {
            margin: 5px 0;
            color: #555;
            font-size: 15px;
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: hotpink;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: deeppink;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>
<main>
    <h2>Wedding Packages</h2>

    <div class="packages-grid">
        <?php while ($package = $result->fetch_assoc()): ?>
            <div class="package-card">
                <img src="images/<?= htmlspecialchars($package['image_url']); ?>" alt="Wedding Package">
                <h3><?= htmlspecialchars($package['name']); ?></h3>
                <p><?= htmlspecialchars($package['description']); ?></p>
                <p><strong>Price:</strong> $<?= htmlspecialchars($package['price']); ?></p>
                <p><strong>Capacity:</strong> <?= htmlspecialchars($package['capacity']); ?> guests</p>
                <a href="booking.php?package_id=<?= $package['id']; ?>" class="btn">Book Now</a>
            </div>
        <?php endwhile; ?>
    </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
