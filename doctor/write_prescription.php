<?php
require_once 'doctor_guard.php';
require_once '../db.php';

$did   = $_SESSION['user_id'];
$error = "";

// ---------- Kaunsi appointment ka prescription likhna hai? ----------
// Pehli dafa page khulta hai to id URL se aati hai ($_GET), form submit hone par hidden field se ($_POST).
if (isset($_POST['appointment_id'])) {
    $aid = (int)$_POST['appointment_id'];
}
else if (isset($_GET['appointment_id'])) {
    $aid = (int)$_GET['appointment_id'];
}
else {
    $aid = 0;
}

// ---------- Appointment ki jaanch (page khulne se pehle) ----------
// Ye appointment isi doctor ki honi chahiye, status Approved/Completed hona chahiye,
// aur is ka prescription pehle se nahi bana hona chahiye.
$stmt = mysqli_prepare($con, "SELECT u.full_name, a.appointment_date, a.patient_id, a.reason, (SELECT COUNT(*) FROM prescriptions p WHERE p.appointment_id = a.id) FROM appointments a JOIN users u ON a.patient_id = u.id WHERE a.id = ? AND a.doctor_id = ? AND a.status IN ('Approved', 'Completed')");
mysqli_stmt_bind_param($stmt, "ii", $aid, $did);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $pname, $adate, $patient_id, $areason, $rx_count);
$found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if (!$found || $rx_count > 0) {
    $_SESSION['flash_msg']  = "Prescription cannot be written for this appointment.";
    $_SESSION['flash_type'] = "error";
    header("Location: appointments.php");
    exit();
}

// ---------- Form submit hone par prescription save karna ----------
if (isset($_POST['btn'])) {

    $diagnosis = trim($_POST['diagnosis']);
    $medicines = trim($_POST['medicines']);
    $notes     = trim($_POST['notes']);

    if (empty($diagnosis) || empty($medicines)) {
        $error = "Diagnosis and medicines are required..";
    }
    else if (strlen($diagnosis) > 255) {
        $error = "Diagnosis is too long (maximum 255 characters)..";
    }
    else {
        $ins = mysqli_prepare($con, "INSERT INTO prescriptions (appointment_id, patient_id, doctor_id, diagnosis, medicines, notes) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($ins, "iiisss", $aid, $patient_id, $did, $diagnosis, $medicines, $notes);

        if (mysqli_stmt_execute($ins)) {
            // Prescription likhte hi appointment ka status "Completed" kar dete hain
            $upd = mysqli_prepare($con, "UPDATE appointments SET status = 'Completed' WHERE id = ?");
            mysqli_stmt_bind_param($upd, "i", $aid);
            mysqli_stmt_execute($upd);

            $_SESSION['flash_msg']  = "Prescription saved and appointment marked as Completed.";
            $_SESSION['flash_type'] = "success";
            header("Location: appointments.php");
            exit();
        }
        else {
            $error = "Something went wrong, please try again..";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Write Prescription - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">Write Prescription</h2>
    <p class="subtitle left">Patient: <?php echo htmlspecialchars($pname); ?> | Appointment date: <?php echo $adate; ?></p>

    <div class="form-card">

        <div class="info-box">Reason for visit: <?php echo htmlspecialchars($areason); ?></div>

        <?php if ($error != "") { ?>
            <div class="msg-error"><?php echo $error; ?></div>
        <?php } ?>

        <form action="" method="POST">
            <!-- hidden field: form submit hone par appointment ki id saath jati hai -->
            <input type="hidden" name="appointment_id" value="<?php echo $aid; ?>">

            <label for="diagnosis">Diagnosis</label>
            <input type="text" name="diagnosis" id="diagnosis" maxlength="255" value="<?php echo isset($_POST['diagnosis']) ? htmlspecialchars($_POST['diagnosis']) : ''; ?>" required>

            <label for="medicines">Medicines (ek line mein ek medicine)</label>
            <textarea name="medicines" id="medicines" required><?php echo isset($_POST['medicines']) ? htmlspecialchars($_POST['medicines']) : ''; ?></textarea>

            <label for="notes">Notes / Advice (optional)</label>
            <textarea name="notes" id="notes"><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''; ?></textarea>

            <button name="btn" class="btn">Save Prescription</button>
        </form>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
