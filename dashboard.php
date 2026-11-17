<?php
session_start();

// Ye "guard" hai. Agar user login nahi hai (session mein user_id nahi)
// to usay zabardasti login page par bhej do. Is ke baghair koi bhi seedha dashboard.php khol sakta hai.
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// htmlspecialchars() naam ko safe banata hai (register.php mein samjhaya hai)
$name  = htmlspecialchars($_SESSION['name']);
$email = htmlspecialchars($_SESSION['email']);
$role  = $_SESSION['role'];

// role ke mutabiq alag menu dikhayenge
if ($role == "doctor") {
    $menu = array("My Patients", "Appointments", "Write Prescription", "My Schedule");
} else {
    $menu = array("Book Appointment", "My Medical Records", "My Prescriptions", "Billing");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dash">

<div class="navbar">
    <h3>Hospital Management System</h3>
    <a href="logout.php" class="logout">Logout</a>
</div>

<div class="container">
    <h2 class="left">Welcome, <?php echo $name; ?>!</h2>
    <p class="subtitle left">
        Logged in as <strong><?php echo ucfirst($role); ?></strong> (<?php echo $email; ?>)
    </p>

    <div class="cards">
        <?php
        // array ke har item ke liye ek card banta ha 
        for ($i = 0; $i < count($menu); $i++) {
            echo "<div class='card'>" . $menu[$i] . "</div>";
        }
        ?>
    </div>
</div>

</body>
</html>
