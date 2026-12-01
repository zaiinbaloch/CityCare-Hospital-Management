<?php
// ===== Doctor ka guard (patient_guard.php jaisa, bas role "doctor" check hota hai) =====
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != "doctor") {
    header("Location: ../login.php");
    exit();
}
?>
