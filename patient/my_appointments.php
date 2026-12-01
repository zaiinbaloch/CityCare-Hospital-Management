<?php
require_once 'patient_guard.php';
require_once '../db.php';

$pid = $_SESSION['user_id'];

// ---------- Appointment cancel karna (Cancel button dabane par) ----------
if (isset($_POST['cancel'])) {
    $aid = (int)$_POST['appointment_id'];

    // NAYI CHEEZ (Roman Urdu): "AND patient_id = ?" lagana bohat zaroori hai.
    // Is se patient sirf APNI appointment cancel kar sakta hai (koi aur ki id bhej kar nahi).
    // "AND status = 'Pending'": sirf wahi cancel ho sakti hai jo abhi approve nahi hui.
    $stmt = mysqli_prepare($con, "UPDATE appointments SET status = 'Cancelled' WHERE id = ? AND patient_id = ? AND status = 'Pending'");
    mysqli_stmt_bind_param($stmt, "ii", $aid, $pid);
    mysqli_stmt_execute($stmt);

    // mysqli_stmt_affected_rows: query ne kitni rows badli. 0 ka matlab kuch nahi badla.
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['flash_msg']  = "Appointment cancelled.";
        $_SESSION['flash_type'] = "success";
    }
    else {
        $_SESSION['flash_msg']  = "This appointment cannot be cancelled.";
        $_SESSION['flash_type'] = "error";
    }
    mysqli_stmt_close($stmt);

    // Redirect karne se page refresh par form dobara submit nahi hota
    header("Location: my_appointments.php");
    exit();
}

// ---------- Is patient ki saari appointments (doctor ka naam JOIN se aata hai) ----------
// NAYI CHEEZ (Roman Urdu): JOIN do tables ko jorta hai. Appointments table mein sirf doctor_id hai,
// JOIN se users table se us doctor ka naam aur specialization bhi mil jati hai.
$stmt = mysqli_prepare($con, "SELECT a.id, d.full_name, d.specialization, a.appointment_date, a.time_slot, a.reason, a.status FROM appointments a JOIN users d ON a.doctor_id = d.id WHERE a.patient_id = ? ORDER BY a.appointment_date DESC, a.id DESC");
mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $dname, $dspec, $date, $slot, $reason, $status);

$count = 0;   // kitni rows aayin, ye ginne ke liye
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Appointments - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">My Appointments</h2>
    <p class="subtitle left">All your bookings and their status</p>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while (mysqli_stmt_fetch($stmt)) { $count++; ?>
            <tr>
                <td>Dr. <?php echo htmlspecialchars($dname); ?></td>
                <td><?php echo htmlspecialchars($dspec); ?></td>
                <td><?php echo $date; ?></td>
                <td><?php echo $slot; ?></td>
                <td><?php echo htmlspecialchars($reason); ?></td>
                <!-- strtolower("Pending") = "pending" -> class "badge-pending" (alag rang) -->
                <td><span class="badge badge-<?php echo strtolower($status); ?>"><?php echo $status; ?></span></td>
                <td>
                    <?php if ($status == "Pending") { ?>
                        <!-- class="confirm-form": script.js delete se pehle "pakka?" wala box dikhati hai -->
                        <form method="POST" class="inline-form confirm-form" data-message="Do you really want to cancel this appointment?">
                            <input type="hidden" name="appointment_id" value="<?php echo $id; ?>">
                            <button name="cancel" class="btn-sm btn-danger">Cancel</button>
                        </form>
                    <?php } else { echo "-"; } ?>
                </td>
            </tr>
            <?php } ?>
        </table>

        <?php if ($count == 0) { ?>
            <p class="empty-text">You have no appointments yet. <a href="book_appointment.php">Book your first appointment</a></p>
        <?php } ?>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
