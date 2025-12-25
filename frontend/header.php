
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Weavers</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="packages.php">Wedding Packages</a>
            <a href="contact.php">Contact Us</a>
            <a href="user_dashboard.php">Dashboard</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                
                <a href="../backend/logout.php">Logout</a> <!-- Correct logout path -->
            <?php else: ?>
                <a href="signup.php">Create Account</a> <!-- Added Signup link -->
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>
<body>

</html>
