<!-- Patient ka navigation bar: har patient page mein include hota hai, is liye ek jagah change karna kaafi hai -->
<div class="navbar">
    <h3>Patient Portal</h3>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="book_appointment.php">Book Appointment</a>
        <a href="my_appointments.php">My Appointments</a>
        <a href="my_prescriptions.php">Prescriptions</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</div>
<?php
// Flash message (agar koi ho to) navbar ke neeche dikha do
require_once '../flash.php';
?>
