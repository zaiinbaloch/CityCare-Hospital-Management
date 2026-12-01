<?php
// ===== Patient ka guard =====
// Roman Urdu: Ye file har patient page ke upar require_once se jorni hai.
// Dekhti hai: user login hai AUR us ka role "patient" hai? Warna login page par wapis bhej deti hai.
// Is se doctor/admin patient pages nahi khol sakte, aur bina login wala koi bhi nahi.
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "patient") {
    // "../" ka matlab ek folder peeche (patient folder se bahar, main project folder mein)
    header("Location: ../login.php");
    exit();
}
?>
