<?php
require_once 'db.php';
// NAYI CHEEZ (Roman Urdu): helpers.php mein old() aur selected() functions hain
require_once 'helpers.php';

$error = "";

// Doctors ki specializations ki list (array, Lecture 7 jaisa)
$specializations = array("General Physician", "Cardiology", "Neurology", "Orthopedics", "Pediatrics", "Dermatology", "Gynecology", "ENT", "Dentistry");

// Lecture 8 jaisa: button ka name "btn" hai, isset se check karte hain ke form submit hua ya nahi
if (isset($_POST['btn'])) {

    // trim() shuru aur aakhir ke faltu spaces hata deta hai
    $name   = trim($_POST['fullname']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $age    = trim($_POST['age']);
    $role   = $_POST['role'];
    $pass   = $_POST['password'];
    $cpass  = $_POST['confirm'];
    $spec   = isset($_POST['specialization']) ? trim($_POST['specialization']) : "";

    // Patient ki specialization nahi hoti, is liye usay khali kar dete hain
    if ($role != "doctor") {
        $spec = "";
    }

    // Lecture 8 jaisa empty() check
    if (empty($name) || empty($email) || empty($phone) || empty($gender) || empty($age) || empty($pass) || empty($cpass)) {
        $error = "Please fill all fields..";
    }
    // filter_var() check karta hai ke email sahi format mein hai (abc@gmail.com)
    else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address..";
    }
    else if ($age < 1 || $age > 120) {
        $error = "Please enter a valid age..";
    }
    else if (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters..";
    }
    else if ($pass != $cpass) {
        $error = "Passwords do not match..";
    }
    // Role sirf patient ya doctor ho sakta hai (koi browser se zabardasti admin na bana le)
    else if ($role != "patient" && $role != "doctor") {
        $error = "Invalid account type..";
    }
    // NAYI CHEEZ (Roman Urdu): in_array() dekhta hai ke chuni hui cheez list (array) mein maujood hai ya nahi
    else if ($role == "doctor" && !in_array($spec, $specializations)) {
        $error = "Please select your specialization..";
    }
    else {
        // ---- Check karo ke ye email pehle se registered to nahi ----
        // Prepared Statement: query mein ? lagate hain aur data alag se bhejte hain,
        // is se "SQL Injection" hack nahi ho sakta (Lecture wali seedhi query mein ye khatra tha).
        $check = mysqli_prepare($con, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);   // "s" = string
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "This email is already registered..";
        }
        else {
            // password_hash() password ko ek lambay code (hash) mein badal deta hai jo wapis password nahi banta.
            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($con, "INSERT INTO users (full_name, email, phone, gender, age, role, specialization, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            // Types: s = string, i = integer -> name,email,phone,gender (s) age (i) role,spec,password (s)
            mysqli_stmt_bind_param($stmt, "ssssisss", $name, $email, $phone, $gender, $age, $role, $spec, $hashed);
            $res = mysqli_stmt_execute($stmt);

            if ($res) {
                // Lecture 8 jaisa alert, phir login page par bhej dete hain
                echo "<script> alert('Registered Successfully..'); window.location='login.php'; </script>";
            }
            else {
                $error = "Something went wrong, please try again..";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Account - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box" id="registerBox">
    <h2>Create Account</h2>
    <p class="subtitle">Hospital Management System</p>

    <?php if ($error != "") { ?>
        <div class="msg-error"><?php echo $error; ?></div>
    <?php } ?>

    <form action="" method="POST" id="registerForm">

        <label for="fullname">Full Name</label>
        <input type="text" name="fullname" id="fullname" value="<?php echo old('fullname'); ?>" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?php echo old('email'); ?>" required>

        <label for="phone">Phone Number</label>
        <input type="text" name="phone" id="phone" value="<?php echo old('phone'); ?>" required>

        <div class="row">
            <div>
                <label for="gender">Gender</label>
                <select name="gender" id="gender" required>
                    <option value="">-- Select --</option>
                    <option value="Male" <?php echo selected('gender', 'Male'); ?>>Male</option>
                    <option value="Female" <?php echo selected('gender', 'Female'); ?>>Female</option>
                    <option value="Other" <?php echo selected('gender', 'Other'); ?>>Other</option>
                </select>
            </div>
            <div>
                <label for="age">Age</label>
                <input type="number" name="age" id="age" value="<?php echo old('age'); ?>" required>
            </div>
        </div>

        <label for="role">Account Type</label>
        <select name="role" id="role" required>
            <option value="patient" <?php echo selected('role', 'patient'); ?>>Patient</option>
            <option value="doctor" <?php echo selected('role', 'doctor'); ?>>Doctor</option>
        </select>

        <!-- NAYI CHEEZ (Roman Urdu): Ye box sirf tab dikhta hai jab Account Type "Doctor" ho.
             Dikhana/chhupana script.js karti hai (role select ke "change" event par). -->
        <div id="specBox" style="display: <?php echo (old('role') == 'doctor') ? 'block' : 'none'; ?>;">
            <label for="specialization">Specialization</label>
            <select name="specialization" id="specialization">
                <option value="">-- Select --</option>
                <?php
                // Array ke har item ke liye ek <option> banao (for loop, Lecture 7)
                for ($i = 0; $i < count($specializations); $i++) {
                    echo "<option value='" . $specializations[$i] . "' " . selected('specialization', $specializations[$i]) . ">" . $specializations[$i] . "</option>";
                }
                ?>
            </select>
        </div>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="pass-field" required>

        <label for="confirm">Confirm Password</label>
        <input type="password" name="confirm" id="confirm" class="pass-field" required>

        <label class="show-pass"><input type="checkbox" id="showPass"> Show Password</label>

        <button name="btn" class="btn">Create Account</button>
    </form>

    <p class="link-text">Already have an account? <a href="login.php">Login here</a></p>
</div>

<!-- Lecture 5: external .js file ko <script src=""> se link karte hain -->
<script src="script.js"></script>
</body>
</html>
