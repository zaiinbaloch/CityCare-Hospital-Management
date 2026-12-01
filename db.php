<?php
// ===== Database Connection (Lecture 7: Connection with MySQL Server) =====
// Parameters: server, username, password, database name
// XAMPP mein default username "root" hota hai aur password khali ("") hota hai.
$con = mysqli_connect("localhost", "root", "", "hospital_db");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// NAYI CHEEZ (Roman Urdu): Connection ka code hum sirf ek file (db.php) mein likhte hain
// aur baaqi pages mein require_once se jorr dete hain. Is se har page mein
// baar baar connection likhna nahi parta, aur password change karna ho to sirf yahan karna hai.
?>
