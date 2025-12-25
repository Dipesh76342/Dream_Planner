<?php
require '../backend/db.php';

$result = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>User Reviews - Dream Weavers</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <h2>Customer Reviews</h2>
    <div class="reviews-list">
        <?php while ($review = $result->fetch_assoc()): ?>
            <div class="review-card">
                <h3><?= htmlspecialchars($review['name']); ?></h3>
                <p><?= htmlspecialchars($review['comment']); ?></p>
                <p><strong>Rating:</strong> ⭐️<?= htmlspecialchars($review['rating']); ?>/5</p>
            </div>
        <?php endwhile; ?>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
