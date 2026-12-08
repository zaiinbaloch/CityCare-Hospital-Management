<?php
// ===== Database Connection (Lecture 7: Connection with MySQL Server) =====
// Parameters: server, username, password, database name
// XAMPP mein default username "root" hota hai aur password khali ("") hota hai.
$con = mysqli_connect("localhost", "root", "", "hospital_db");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());