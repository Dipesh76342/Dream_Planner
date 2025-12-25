<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="../assets/style.css" />
  <title>Login</title>
</head>
<?php include('header.php'); ?>
<div class="main-wrapper">
    <div class="form-container">
        <form action="../backend/login.php" method="POST" class="form-box">
            <h2>Login to DreamWeavers</h2>
            <input type="email" name="email" placeholder="Email" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit">Login</button>
            <p class="text-center">Don't have an account? <a href="signup.php">Sign Up</a></p>
        </form>
    </div>
</div>
</body>
<?php include('footer.php'); ?>
</html>
