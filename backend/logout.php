<?php
require '../backend/db.php'; 
session_start();
session_destroy();
header("Location: ../frontend/login.php");
exit();
?>
