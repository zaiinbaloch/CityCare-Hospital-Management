<?php
session_start();

// Agar user pehle se login hai to home page ki zarurat nahi, seedha uske dashboard par bhej do
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" id="homeBox">
    <h2>Hospital Management System</h2>
    <p class="subtitle">Book appointments, consult doctors and manage records online</p>

    <!-- Ye <a> tags hain lekin class "btn btn-link" se button jaisay nazar aate hain -->
    <a href="login.php" class="btn btn-link">Login</a>
    <a href="register.php" class="btn btn-link btn-outline">Create Account</a>
</div>

</body>
</html>
