<?php
require_once 'doctor_guard.php';
require_once '../db.php';

$did  = $_SESSION['user_id'];
$name = htmlspecialchars($_SESSION['name']);

// ---------- Is doctor ki appointments ki ginti ----------
$stmt = mysqli_prepare($con, "SELECT COUNT(*), SUM(status='Pending'), SUM(status='Approved'), SUM(status='Completed') FROM appointments WHERE doctor_id = ?");
mysqli_stmt_bind_param($stmt, "i", $did);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $total, $pending, $approved, $completed);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

$pending   = (int)$pending;
$approved  = (int)$approved;
$completed = (int)$completed;

// ---------- Aane wali 5 approved appointments (aaj ya aage ki date wali) ----------
// CURDATE() MySQL ka function hai jo aaj ki date deta hai.
$up = mysqli_prepare($con, "SELECT u.full_name, a.appointment_date, a.time_slot, a.reason FROM appointments a JOIN users u ON a.patient_id = u.id WHERE a.doctor_id = ? AND a.status = 'Approved' AND a.appointment_date >= CURDATE() ORDER BY a.appointment_date, a.time_slot LIMIT 5");
mysqli_stmt_bind_param($up, "i", $did);
mysqli_stmt_execute($up);
mysqli_stmt_bind_result($up, $pname, $adate, $slot, $reason);

$count = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">Welcome, Dr. <?php echo $name; ?>!</h2>
    <p class="subtitle left">Your appointments overview</p>

    <div class="stats">
        <div class="stat"><h1><?php echo $total; ?></h1><p>Total Appointments</p></div>
        <div class="stat"><h1><?php echo $pending; ?></h1><p>Waiting for Approval</p></div>
        <div class="stat"><h1><?php echo $approved; ?></h1><p>Approved</p></div>
        <div class="stat"><h1><?php echo $completed; ?></h1><p>Completed</p></div>
    </div>

    <h3>Upcoming Approved Appointments</h3>
    <div class="table-wrap">
        <table>
            <tr>
                <th>Patient</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
            </tr>
            <?php while (mysqli_stmt_fetch($up)) { $count++; ?>
            <tr>
                <td><?php echo htmlspecialchars($pname); ?></td>
                <td><?php echo $adate; ?></td>
                <td><?php echo $slot; ?></td>
                <td><?php echo htmlspecialchars($reason); ?></td>
            </tr>
            <?php } ?>
        </table>

        <?php if ($count == 0) { ?>
            <p class="empty-text">No upcoming approved appointments.</p>
        <?php } ?>
    </div>

    <h3>Quick Links</h3>
    <div class="cards">
        <a class="card" href="appointments.php">Manage Appointments</a>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
