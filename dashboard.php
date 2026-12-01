<?php
session_start();

// ===== Ye file "traffic police" hai =====
// NAYI CHEEZ (Roman Urdu): Is file ka apna koi page nahi. Ye sirf dekhti hai ke user kaun hai (role)
// aur usay uske sahi dashboard par bhej deti hai. Login ke baad hum sab ko yahin bhejte hain.

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] == "admin") {
    header("Location: admin/dashboard.php");
}
else if ($_SESSION['role'] == "doctor") {
    header("Location: doctor/dashboard.php");
}
else {
    header("Location: patient/dashboard.php");
}
exit();
?>
