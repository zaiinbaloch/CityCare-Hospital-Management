<?php
require_once 'patient_guard.php';
require_once '../db.php';

$pid = $_SESSION['user_id'];

// Is patient ke saare prescriptions. JOIN se doctor ka naam aur appointment ki date bhi mil jati hai.
$stmt = mysqli_prepare($con, "SELECT d.full_name, d.specialization, a.appointment_date, p.diagnosis, p.medicines, p.notes, p.created_at FROM prescriptions p JOIN users d ON p.doctor_id = d.id JOIN appointments a ON p.appointment_id = a.id WHERE p.patient_id = ? ORDER BY p.id DESC");
mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $dname, $dspec, $adate, $diagnosis, $medicines, $notes, $created);

$count = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Prescriptions - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">My Prescriptions</h2>
    <p class="subtitle left">Medicines and advice written by your doctors</p>

    <?php while (mysqli_stmt_fetch($stmt)) { $count++; ?>
        <div class="rx-card">
            <h4>Dr. <?php echo htmlspecialchars($dname); ?> (<?php echo htmlspecialchars($dspec); ?>)</h4>
            <p class="rx-meta">Appointment date: <?php echo $adate; ?></p>
            <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($diagnosis); ?></p>
            <!-- NAYI CHEEZ (Roman Urdu): nl2br() text ki nayi lines (Enter) ko <br> bana deta hai,
                 taake har medicine alag line mein nazar aaye -->
            <p><strong>Medicines:</strong><br><?php echo nl2br(htmlspecialchars($medicines)); ?></p>
            <?php if ($notes != "") { ?>
                <p><strong>Doctor's Notes:</strong><br><?php echo nl2br(htmlspecialchars($notes)); ?></p>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($count == 0) { ?>
        <div class="table-wrap"><p class="empty-text">No prescriptions yet. They appear here after a doctor completes your appointment.</p></div>
    <?php } ?>
</div>

<script src="../script.js"></script>
</body>
</html>
