<?php
// ===== Chhote madadgar functions (register.php aur book_appointment.php mein use hote hain) =====
// NAYI CHEEZ (Roman Urdu): function ek chhota code ka tukra hota hai jise hum baar baar naam se bula sakte hain.
// Ye JavaScript ke function jaisa hi hai (Lecture 5), bas PHP mein bhi aise hi likhte hain.

// old(): form submit ke baad agar ghalti ho jaye to pehle se likha hua text wapis box mein dikhata hai.
// htmlspecialchars() user ke likhe hue data ko safe banata hai (hacking se bachata hai).
function old($field) {
    return isset($_POST[$field]) ? htmlspecialchars($_POST[$field]) : "";
}

// selected(): dropdown (select) mein pehle se chuni hui option ko "selected" rakhta hai.
function selected($field, $value) {
    if (isset($_POST[$field]) && $_POST[$field] == $value) {
        return "selected";
    }
    return "";
}
?>
