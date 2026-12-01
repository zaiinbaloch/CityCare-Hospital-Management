<?php
// ===== ADMIN STEP 1A: Pehla admin account banana (SIRF EK BAAR chalana hai) =====
// NAYI CHEEZ (Roman Urdu): register.php se admin nahi ban sakta (hum ne jaan boojh kar roka hai,
// warna koi bhi khud ko admin bana leta). Is liye admin ek khaas script se banta hai.
// Is file ko browser mein ek baar kholo, admin ban jaye to is file ko DELETE kar do!
require_once 'db.php';

// ---- Yahan apni marzi ka admin email/password likh sakte hain ----
$name   = "System Admin";
$email  = "admin@hospital.com";
$phone  = "03000000000";
$gender = "Other";
$age    = 30;
$role   = "admin";
$plain  = "Admin@123";   // Ye woh password hai jo login par likhna hoga

// Pehle check karo ke ye admin pehle se to nahi bana hua
$check = mysqli_prepare($con, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {
    echo "Admin already exists. Please delete create_admin.php now.";
}
else {
    // Password hash karke save karte hain (register.php wali wajah)
    $hashed = password_hash($plain, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($con, "INSERT INTO users (full_name, email, phone, gender, age, role, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssssiss", $name, $email, $phone, $gender, $age, $role, $hashed);

    if (mysqli_stmt_execute($stmt)) {
        echo "Admin created successfully!<br>Email: $email<br>Password: $plain<br><br>";
        echo "<strong>IMPORTANT: Ab create_admin.php file delete kar dein.</strong>";
    }
    else {
        echo "Something went wrong..";
    }
}
?>
