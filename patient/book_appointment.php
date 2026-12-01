<?php
require_once 'patient_guard.php';
require_once '../db.php';
require_once '../helpers.php';   // old() aur selected() yahan se aate hain

$pid   = $_SESSION['user_id'];
$error = "";

// Din ke time slots (array). Patient inhi mein se koi ek chun sakta hai.
$slots = array(
    "09:00 AM - 10:00 AM",
    "10:00 AM - 11:00 AM",
    "11:00 AM - 12:00 PM",
    "12:00 PM - 01:00 PM",
    "02:00 PM - 03:00 PM",
    "03:00 PM - 04:00 PM",
    "04:00 PM - 05:00 PM"
);

// Dropdown ke liye saare doctors ki list. Yahan user se koi input nahi le rahe,
// is liye Lecture 7 wali seedhi mysqli_query theek hai.
$doctors = mysqli_query($con, "SELECT id, full_name, specialization FROM users WHERE role = 'doctor' ORDER BY full_name");

if (isset($_POST['btn'])) {

    // (int) text ko number bana deta hai. Agar koi ghalat cheez bheje to 0 ban jata hai.
    $doctor_id = (int)$_POST['doctor_id'];
    $date      = $_POST['date'];
    $slot      = $_POST['slot'];
    $reason    = trim($_POST['reason']);

    // Date "2026-12-25" format mein aati hai. explode("-") usay 3 hisson mein torh deta hai: saal, mahina, din.
    $parts = explode("-", $date);

    if ($doctor_id == 0 || empty($date) || empty($slot) || empty($reason)) {
        $error = "Please fill all fields..";
    }
    // NAYI CHEEZ (Roman Urdu): checkdate() dekhta hai ke date asli hai (jaise 30 February asli nahi hoti)
    else if (count($parts) != 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
        $error = "Please select a valid date..";
    }
    // date("Y-m-d") aaj ki date deta hai. Is format mein dono dates ko seedha compare kar sakte hain.
    else if ($date < date("Y-m-d")) {
        $error = "You cannot book an appointment in the past..";
    }
    else if (!in_array($slot, $slots)) {
        $error = "Invalid time slot..";
    }
    else if (strlen($reason) > 255) {
        $error = "Reason is too long (maximum 255 characters)..";
    }
    else {
        // ---- Check 1: ye doctor sach mein doctor hai? ----
        $d = mysqli_prepare($con, "SELECT id FROM users WHERE id = ? AND role = 'doctor'");
        mysqli_stmt_bind_param($d, "i", $doctor_id);
        mysqli_stmt_execute($d);
        mysqli_stmt_store_result($d);

        if (mysqli_stmt_num_rows($d) == 0) {
            $error = "Selected doctor was not found..";
        }
        else {
            // ---- Check 2: us doctor ka us din us time par koi aur appointment to nahi? ----
            // Pending ya Approved appointment slot ko rok leti hai. Rejected/Cancelled slot ko free kar deti hain.
            $c = mysqli_prepare($con, "SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND time_slot = ? AND status IN ('Pending', 'Approved')");
            mysqli_stmt_bind_param($c, "iss", $doctor_id, $date, $slot);
            mysqli_stmt_execute($c);
            mysqli_stmt_store_result($c);

            if (mysqli_stmt_num_rows($c) > 0) {
                $error = "This time slot is already booked. Please choose another slot or date..";
            }
            else {
                // ---- Sab theek hai: appointment save karo (status khud "Pending" ban jata hai) ----
                $ins = mysqli_prepare($con, "INSERT INTO appointments (patient_id, doctor_id, appointment_date, time_slot, reason) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($ins, "iisss", $pid, $doctor_id, $date, $slot, $reason);

                if (mysqli_stmt_execute($ins)) {
                    // Flash message: agle page par ek baar dikhega
                    $_SESSION['flash_msg']  = "Appointment booked! Please wait for the doctor's approval.";
                    $_SESSION['flash_type'] = "success";
                    header("Location: my_appointments.php");
                    exit();
                }
                else {
                    $error = "Something went wrong, please try again..";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">Book an Appointment</h2>
    <p class="subtitle left">Choose a doctor, date and time</p>

    <div class="form-card">

        <?php if ($error != "") { ?>
            <div class="msg-error"><?php echo $error; ?></div>
        <?php } ?>

        <form action="" method="POST">

            <label for="doctor_id">Doctor</label>
            <select name="doctor_id" id="doctor_id" required>
                <option value="">-- Select Doctor --</option>
                <?php
                // NAYI CHEEZ (Roman Urdu): while loop + mysqli_fetch_assoc: query ki har row ek ek karke $row mein aati hai.
                // Har doctor ke liye ek <option> banta hai.
                while ($row = mysqli_fetch_assoc($doctors)) {
                    echo "<option value='" . $row['id'] . "' " . selected('doctor_id', $row['id']) . ">Dr. " . htmlspecialchars($row['full_name']) . " (" . htmlspecialchars($row['specialization']) . ")</option>";
                }
                ?>
            </select>

            <label for="date">Date</label>
            <!-- min="..." se purani dates calendar mein band ho jati hain (PHP ki aaj ki date lagayi hai) -->
            <input type="date" name="date" id="date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo old('date'); ?>" required>

            <label for="slot">Time Slot</label>
            <select name="slot" id="slot" required>
                <option value="">-- Select Time --</option>
                <?php
                for ($i = 0; $i < count($slots); $i++) {
                    echo "<option value='" . $slots[$i] . "' " . selected('slot', $slots[$i]) . ">" . $slots[$i] . "</option>";
                }
                ?>
            </select>

            <label for="reason">Reason for Visit</label>
            <textarea name="reason" id="reason" maxlength="255" required><?php echo old('reason'); ?></textarea>

            <button name="btn" class="btn">Book Appointment</button>
        </form>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
