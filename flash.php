<?php
// ===== Flash Message (ek baar dikhne wala message) =====
// NAYI CHEEZ (Roman Urdu): Jab hum koi kaam karke page redirect karte hain (jaise appointment cancel),
// to message $_SESSION mein rakh dete hain. Ye file usay ek baar screen par dikha kar mita deti hai.
// Is se "Appointment booked!" jaisa message sirf ek dafa nazar aata hai, refresh par nahi.
if (isset($_SESSION['flash_msg'])) {
    echo "<div class='flash flash-" . $_SESSION['flash_type'] . "'>" . htmlspecialchars($_SESSION['flash_msg']) . "</div>";
    unset($_SESSION['flash_msg']);
    unset($_SESSION['flash_type']);
}
?>
