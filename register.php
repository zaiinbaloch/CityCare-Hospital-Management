<?php
require_once 'db.php';

$error = "";
function old($field) {
    return isset($_POST[$field]) ? htmlspecialchars($_POST[$field]) : "";
}

// Lecture 8 jaisa: button ka name "btn" hai, isset se check karte hain ke form submit hua ya nahi
if (isset($_POST['btn'])) {

    // trim() data ke shuru aur aakhir ke faltu spaces hata deta hai.
    $name   = trim($_POST['fullname']);
    $email  = trim($_POST['email']);
    $phone  = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $age    = trim($_POST['age']);
    $role   = $_POST['role'];
    $pass   = $_POST['password'];
    $cpass  = $_POST['confirm'];

    // Lecture 8 jaisa empty() check
    if (empty($name) || empty($email) || empty($phone) || empty($gender) || empty($age) || empty($pass) || empty($cpass)) {
        $error = "Please fill all fields..";
    }
    //  filter_var() check karta hai ke email sahi format mein hai (abc@gmail.com)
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
    else {
        // ---- Check karo ke ye email pehle se registered to nahi ----
        // NAYI CHEEZ (Roman Urdu): Lecture mein query seedhi likhi thi:
        //   insert into stud values('$ab','$sn')
        // Is tarah likhne se "SQL Injection" hack ho sakta hai. Is liye hum "Prepared Statement" use kar rahe hain:
        // query mein ? lagate hain aur data alag se bhejte hain, is se hacker query nahi badal sakta.
        $check = mysqli_prepare($con, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);   // "s" = string
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $error = "This email is already registered..";
        }
        else {
           
            $hashed = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($con, "INSERT INTO users (full_name, email, phone, gender, age, role, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            // Types: s = string, i = integer  ->  name,email,phone,gender (s) age (i) role,password (s)
            mysqli_stmt_bind_param($stmt, "ssssiss", $name, $email, $phone, $gender, $age, $role, $hashed);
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
    <!-- Lecture 2/3/4 wali CSS ek external file mein hai -->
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
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label for="age">Age</label>
                <input type="number" name="age" id="age" value="<?php echo old('age'); ?>" required>
            </div>
        </div>

        <label for="role">Account Type</label>
        <select name="role" id="role" required>
            <option value="patient">Patient</option>
            <option value="doctor">Doctor</option>
        </select>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="pass-field" required>

        <label for="confirm">Confirm Password</label>
        <input type="password" name="confirm" id="confirm" class="pass-field" required>

        <!-- NAYI CHEEZ (Roman Urdu): Ye checkbox JavaScript (script.js) se password dikhata/chhupata hai -->
        <label class="show-pass"><input type="checkbox" id="showPass"> Show Password</label>

        <button name="btn" class="btn">Create Account</button>
    </form>

    <p class="link-text">Already have an account? <a href="login.php">Login here</a></p>
</div>

<script src="script.js"></script>
</body>
</html>
