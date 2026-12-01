<?php
require_once 'doctor_guard.php';
require_once '../db.php';

$did = $_SESSION['user_id'];

// ---------- Doctor ka action: Approve / Reject / Complete ----------
if (isset($_POST['action'])) {

    $aid    = (int)$_POST['appointment_id'];
    $action = $_POST['action'];

    // NAYI CHEEZ (Roman Urdu): Har action ke liye batate hain ke status kya banega ($new)
    // aur abhi status kya hona chahiye ($from). Is se koi ulta seedha kaam nahi ho sakta,
    // jaise Rejected appointment ko dobara Approve karna.
    if ($action == "approve") {
        $new = "Approved";  $from = "Pending";
    }
    else if ($action == "reject") {
        $new = "Rejected";  $from = "Pending";
    }
    else if ($action == "complete") {
        $new = "Completed"; $from = "Approved";
    }
    else {
        $new = "";
    }

    if ($new != "") {
        // "AND doctor_id = ?" se doctor sirf APNI appointments badal sakta hai
        $stmt = mysqli_prepare($con, "UPDATE appointments SET status = ? WHERE id = ? AND doctor_id = ? AND status = ?");
        mysqli_stmt_bind_param($stmt, "siis", $new, $aid, $did, $from);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['flash_msg']  = "Appointment marked as " . $new . ".";
            $_SESSION['flash_type'] = "success";
        }
        else {
            $_SESSION['flash_msg']  = "This action is not allowed for this appointment.";
            $_SESSION['flash_type'] = "error";
        }
        mysqli_stmt_close($stmt);
    }

    header("Location: appointments.php");
    exit();
}

// ---------- Is doctor ki saari appointments ----------
// Aakhri column: (SELECT COUNT(*) ...) ek chhota query hai jo batata hai ke is appointment ka prescription ban chuka hai ya nahi.
$stmt = mysqli_prepare($con, "SELECT a.id, u.full_name, u.age, u.gender, u.phone, a.appointment_date, a.time_slot, a.reason, a.status, (SELECT COUNT(*) FROM prescriptions p WHERE p.appointment_id = a.id) FROM appointments a JOIN users u ON a.patient_id = u.id WHERE a.doctor_id = ? ORDER BY a.appointment_date DESC, a.id DESC");
mysqli_stmt_bind_param($stmt, "i", $did);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $pname, $page, $pgender, $pphone, $date, $slot, $reason, $status, $rx);

$count = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Appointments - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">My Appointments</h2>
    <p class="subtitle left">Approve requests, complete visits and write prescriptions</p>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Patient</th>
                <th>Age / Gender</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php while (mysqli_stmt_fetch($stmt)) { $count++; ?>
            <tr>
                <td><?php echo htmlspecialchars($pname); ?></td>
                <td><?php echo $page; ?> / <?php echo htmlspecialchars($pgender); ?></td>
                <td><?php echo htmlspecialchars($pphone); ?></td>
                <td><?php echo $date; ?></td>
                <td><?php echo $slot; ?></td>
                <td><?php echo htmlspecialchars($reason); ?></td>
                <td><span class="badge badge-<?php echo strtolower($status); ?>"><?php echo $status; ?></span></td>
                <td>
                    <?php if ($status == "Pending") { ?>

                        <form method="POST" class="inline-form">
                            <input type="hidden" name="appointment_id" value="<?php echo $id; ?>">
                            <!-- button ka name="action" aur value="approve": PHP mein $_POST['action'] == "approve" milta hai -->
                            <button name="action" value="approve" class="btn-sm btn-success">Approve</button>
                        </form>

                        <form method="POST" class="inline-form confirm-form" data-message="Reject this appointment?">
                            <input type="hidden" name="appointment_id" value="<?php echo $id; ?>">
                            <button name="action" value="reject" class="btn-sm btn-danger">Reject</button>
                        </form>

                    <?php } else if ($status == "Approved" || $status == "Completed") { ?>

                        <?php if ($rx == 0) { ?>
                            <?php if ($status == "Approved") { ?>
                                <form method="POST" class="inline-form">
                                    <input type="hidden" name="appointment_id" value="<?php echo $id; ?>">
                                    <button name="action" value="complete" class="btn-sm btn-success">Mark Completed</button>
                                </form>
                            <?php } ?>
                            <!-- NAYI CHEEZ (Roman Urdu): "?appointment_id=5" URL ke saath data bhejta hai.
                                 Dusra page usay $_GET['appointment_id'] se padhta hai. -->
                            <a class="btn-sm" href="write_prescription.php?appointment_id=<?php echo $id; ?>">Write Prescription</a>
                        <?php } else { ?>
                            Prescription added
                        <?php } ?>

                    <?php } else { echo "-"; } ?>
                </td>
            </tr>
            <?php } ?>
        </table>

        <?php if ($count == 0) { ?>
            <p class="empty-text">No appointments yet.</p>
        <?php } ?>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
