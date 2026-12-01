<?php
require_once 'admin_guard.php';
require_once '../db.php';

// ---------- Appointment delete karna ----------
if (isset($_POST['delete_appt'])) {
    $aid = (int)$_POST['appointment_id'];

    $stmt = mysqli_prepare($con, "DELETE FROM appointments WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $aid);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['flash_msg']  = "Appointment deleted.";
        $_SESSION['flash_type'] = "success";
    }
    else {
        $_SESSION['flash_msg']  = "Appointment not found.";
        $_SESSION['flash_type'] = "error";
    }
    mysqli_stmt_close($stmt);

    header("Location: appointments.php");
    exit();
}

// ---------- Saari appointments ----------
// NAYI CHEEZ (Roman Urdu): Yahan users table ko DO dafa JOIN kiya hai: ek dafa patient (p) ke liye aur ek dafa doctor (d) ke liye.
// "AS" se tables aur columns ko chhota/alag naam dete hain (a, p, d).
// Yahan user se koi input nahi le rahe, is liye seedhi mysqli_query theek hai.
$result = mysqli_query($con, "SELECT a.id, p.full_name AS patient, d.full_name AS doctor, d.specialization, a.appointment_date, a.time_slot, a.reason, a.status FROM appointments a JOIN users p ON a.patient_id = p.id JOIN users d ON a.doctor_id = d.id ORDER BY a.appointment_date DESC, a.id DESC");

$count = mysqli_num_rows($result);   // kitni rows aayin
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Appointments - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">All Appointments</h2>
    <p class="subtitle left">Total: <?php echo $count; ?></p>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['patient']); ?></td>
                <td>Dr. <?php echo htmlspecialchars($row['doctor']); ?> (<?php echo htmlspecialchars($row['specialization']); ?>)</td>
                <td><?php echo $row['appointment_date']; ?></td>
                <td><?php echo $row['time_slot']; ?></td>
                <td><?php echo htmlspecialchars($row['reason']); ?></td>
                <td><span class="badge badge-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                <td>
                    <form method="POST" class="inline-form confirm-form" data-message="Delete this appointment permanently?">
                        <input type="hidden" name="appointment_id" value="<?php echo $row['id']; ?>">
                        <button name="delete_appt" class="btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>

        <?php if ($count == 0) { ?>
            <p class="empty-text">No appointments in the system yet.</p>
        <?php } ?>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
