<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Weavers - Plan Your Dream Wedding</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #fff;
            color: #333;
        }

        nav {
            background-color: #8e7dbe;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            padding: 14px 20px;
        }

        nav a {
            color: #ffffff;
            margin: 0 12px;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #f4f4f4;
            text-decoration: underline;
        }

        .hero {
            background: linear-gradient(to right, #fce3ec, #e9e4f0);
            padding: 80px 20px;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }

        .btn {
            background-color:rgb(210, 110, 205);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color:rgb(208, 146, 71);
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #f9f9f9;
            font-size: 0.9rem;
            margin-top: 40px;
        }

        footer a {
            color: #8e7dbe;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <a href="index.php">Home</a>
            <a href="packages.php">Wedding Packages</a>
            <a href="booking.php">Book Now</a>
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

    <section class="hero">
        <h1><span style="color: #555">Plan Your Dream Wedding with</span> <span style="color:#f4a261">Dream Weavers</span></h1>
        <p><span style="color: #555">Choose from luxury packages and seamless online booking</span>.</p>
        <a href="packages.php" class="btn">Explore Packages</a>
    </section>

    <footer>
        <p>&copy; 2025 Dream Weavers | Your Dream Wedding Starts Here</p>
        <p>Follow us on <a href="#">Instagram</a> | <a href="#">Facebook</a></p>
    </footer>

</body>
</html>
