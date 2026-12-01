<?php
session_start();

// NAYI CHEEZ (Roman Urdu): Logout ka matlab session ka saara data mita dena.
// session_unset() variables khali karta hai, session_destroy() poora session khatam kar deta hai.
session_unset();
session_destroy();

header("Location: login.php");
exit();
?>
