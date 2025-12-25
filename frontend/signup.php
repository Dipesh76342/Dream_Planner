<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="../frontend/style.css" />
  <title>Sign Up</title>
</head>
<?php include('header.php'); ?>
<body class="gradient-bg">
    <div class="main-wrapper">
        <div class="form-container">
            <form action="../backend/signup.php" method="POST" class="form-box">
            <h2>Sign up to DreamWeavers</h2>
            <input type="text" name="name" placeholder="Full Name" required />
            <input type="email" name="email" placeholder="Email" required />
            <input type="text" name="phone" placeholder="Phone" required />
            <input type="password" name="password" placeholder="Password" required />
            <button type="submit">Create an Account</button>
            <p class="text-center">Already have an account? <a href="login.php">Login</a></p>
            </form>
        </div>
    </div>
</body>
<?php include('footer.php'); ?>
</html>
