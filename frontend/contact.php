<!DOCTYPE html>
<html lang="en">
<head>
    <title>Contact Us - Dream Weavers</title>
    <link rel="stylesheet" href="styles.css">
</head>
<?php include('header.php'); ?>
<body>
    <div class="main-wrapper">
        <div class="form-container">
            <form action="../backend/contact.php" method="POST" class="form-box">
                <h2>Contact Us</h2>
                <?php if (isset($_GET['sent'])): ?>
                    <p style="color: green;">Thank you! Your message has been sent.</p>
                <?php endif; ?>
                <input type="text" name="name" placeholder="Your Name" required />
                <input type="email" name="email" placeholder="Your Email" required />
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>
</body>
<?php include('footer.php'); ?>
</html>
