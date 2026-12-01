<?php
require_once 'patient_guard.php';
// Ye file patient folder ke andar hai, db.php bahar hai, is liye "../db.php" likha hai.
require_once '../db.php';

$pid  = $_SESSION['user_id'];
$name = htmlspecialchars($_SESSION['name']);

// ---------- Appointments ki ginti ----------
// COUNT(*) rows gin'ta hai. SUM(status='Pending') un rows ko gin'ta hai jin ka status Pending hai.
$stmt = mysqli_prepare($con, "SELECT COUNT(*), SUM(status='Pending'), SUM(status='Approved'), SUM(status='Completed') FROM appointments WHERE patient_id = ?");
mysqli_stmt_bind_param($stmt, "i", $pid);   // "i" = integer
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total, $pending, $approved, $completed);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);   // NAYI CHEEZ (Roman Urdu): naya query chalane se pehle purana band karna zaroori hai

// Agar ek bhi row nahi to SUM() ka jawab NULL aata hai, (int) usay 0 bana deta hai
$pending   = (int)$pending;
$approved  = (int)$approved;
$completed = (int)$completed;

// ---------- Prescriptions ki ginti ----------
$stmt2 = mysqli_prepare($con, "SELECT COUNT(*) FROM prescriptions WHERE patient_id = ?");
mysqli_stmt_bind_param($stmt2, "i", $pid);
mysqli_stmt_execute($stmt2);
mysqli_stmt_bind_result($stmt2, $rx_total);
mysqli_stmt_fetch($stmt2);
mysqli_stmt_close($stmt2);

// Menu cards: array ke andar array (har item = naam + link)
$links = array(
    array("Book Appointment", "book_appointment.php"),
    array("My Appointments", "my_appointments.php"),
    array("My Prescriptions", "my_prescriptions.php")
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">Welcome, <?php echo $name; ?>!</h2>
    <p class="subtitle left">Manage your appointments and prescriptions</p>

    <div class="stats">
        <div class="stat"><h1><?php echo $total; ?></h1><p>Total Appointments</p></div>
        <div class="stat"><h1><?php echo $pending; ?></h1><p>Pending</p></div>
        <div class="stat"><h1><?php echo $approved; ?></h1><p>Approved</p></div>
        <div class="stat"><h1><?php echo $rx_total; ?></h1><p>Prescriptions</p></div>
    </div>

    <h3>Quick Links</h3>
    <div class="cards">
        <?php
        // Lecture 7 ka for loop: array ke har item ke liye ek card (link) banao
        for ($i = 0; $i < count($links); $i++) {
            echo "<a class='card' href='" . $links[$i][1] . "'>" . $links[$i][0] . "</a>";
        }
        ?>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
