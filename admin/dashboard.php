<?php
require_once 'admin_guard.php';
require_once '../db.php';

// ---------- 1) Users ki statistics ----------
// COUNT(*) rows gin'ta hai, SUM(role='patient') un rows ko gin'ta hai jin ka role patient hai.
// Yahan user se koi input nahi le rahe, is liye Lecture 7 wali seedhi mysqli_query theek hai.
$res   = mysqli_query($con, "SELECT COUNT(*) AS total, SUM(role='patient') AS patients, SUM(role='doctor') AS doctors FROM users");
$stats = mysqli_fetch_assoc($res);   // ek row ko array bana deta hai: $stats['total'], $stats['patients'] ...

$total    = (int)$stats['total'];
$patients = (int)$stats['patients'];
$doctors  = (int)$stats['doctors'];

// ---------- 2) Appointments ki statistics ----------
$res2  = mysqli_query($con, "SELECT COUNT(*) AS total, SUM(status='Pending') AS pending FROM appointments");
$astat = mysqli_fetch_assoc($res2);

$appt_total   = (int)$astat['total'];
$appt_pending = (int)$astat['pending'];

// ---------- 3) Aakhri 5 registered users ----------
$recent_users = mysqli_query($con, "SELECT full_name, email, role, created_at FROM users ORDER BY id DESC LIMIT 5");

// ---------- 4) Aakhri 5 appointments (patient aur doctor dono ke naam JOIN se) ----------
$recent_appts = mysqli_query($con, "SELECT p.full_name AS patient, d.full_name AS doctor, a.appointment_date, a.time_slot, a.status FROM appointments a JOIN users p ON a.patient_id = p.id JOIN users d ON a.doctor_id = d.id ORDER BY a.id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
    <p class="subtitle left">Hospital overview</p>

    <div class="stats">
        <div class="stat"><h1><?php echo $total; ?></h1><p>Total Users</p></div>
        <div class="stat"><h1><?php echo $patients; ?></h1><p>Patients</p></div>
        <div class="stat"><h1><?php echo $doctors; ?></h1><p>Doctors</p></div>
        <div class="stat"><h1><?php echo $appt_total; ?></h1><p>Appointments</p></div>
        <div class="stat"><h1><?php echo $appt_pending; ?></h1><p>Pending Appointments</p></div>
    </div>

    <h3>Recently Registered Users</h3>
    <div class="table-wrap">
        <table>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Registered</th></tr>
            <?php
            // while + mysqli_fetch_assoc: har row ek ek karke $row mein aati hai jab tak rows khatam na hon
            while ($row = mysqli_fetch_assoc($recent_users)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td><span class='badge badge-" . $row['role'] . "'>" . ucfirst($row['role']) . "</span></td>";
                echo "<td>" . $row['created_at'] . "</td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>

    <h3>Recent Appointments</h3>
    <div class="table-wrap">
        <table>
            <tr><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr>
            <?php
            while ($row = mysqli_fetch_assoc($recent_appts)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['patient']) . "</td>";
                echo "<td>Dr. " . htmlspecialchars($row['doctor']) . "</td>";
                echo "<td>" . $row['appointment_date'] . "</td>";
                echo "<td>" . $row['time_slot'] . "</td>";
                echo "<td><span class='badge badge-" . strtolower($row['status']) . "'>" . $row['status'] . "</span></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>

    <h3>Quick Links</h3>
    <div class="cards">
        <a class="card" href="users.php">Manage Users</a>
        <a class="card" href="appointments.php">All Appointments</a>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
