<?php
// ===== Admin ka guard =====
// Roman Urdu: Ye file har admin page ke upar require_once se jorni hai.
// Dekhti hai: user login hai AUR us ka role "admin" hai? Warna login page par wapis bhej deti hai.
// Is se patient/doctor admin pages nahi khol sakte, chahe address bar mein seedha admin/users.php likh dein.
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin") {
    header("Location: ../login.php");
    exit();
}
?>
