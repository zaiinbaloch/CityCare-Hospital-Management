<?php
// NAYI CHEEZ (Roman Urdu): session_start() har us page ke sab se upar likhna zaroori hai jahan session use ho.
// Session ek yaadasht hai jo server par rehti hai: isse website ko pata rehta hai ke user login hai.
session_start();
require_once 'db.php';

// Agar user pehle se login hai to dobara login page dikhane ki zarurat nahi.
// dashboard.php (router) khud role dekh kar sahi dashboard par bhej dega.
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['btn'])) {

    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    if (empty($email) || empty($pass)) {
        $error = "Please fill all fields..";
    }
    else {
        // Prepared statement: email se user dhoondte hain, password query mein compare nahi karte.
        $stmt = mysqli_prepare($con, "SELECT id, full_name, email, role, password FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        // Query ke columns ko in variables mein rakh lo (order wahi jo SELECT mein likha hai)
        mysqli_stmt_bind_result($stmt, $id, $fname, $mail, $role, $hash);

        // password_verify() user ke likhe password ko database wale hash se match karta hai.
        // Hash wapis password nahi banta, is liye "==" se compare nahi kar sakte.
        if (mysqli_stmt_fetch($stmt) && password_verify($pass, $hash)) {

            // Naya session id bana dete hain taake session chori hone ka khatra kam ho.
            session_regenerate_id(true);

            // $_SESSION mein user ki info save karte hain jo baaqi pages par kaam aayegi
            $_SESSION['user_id'] = $id;
            $_SESSION['name']    = $fname;
            $_SESSION['email']   = $mail;
            $_SESSION['role']    = $role;

            // header("Location: ...") user ko dusre page par bhej deta hai, exit() uske baad ka code rok deta hai.
            header("Location: dashboard.php");
            exit();
        }
        else {
            // Jaan boojh kar ek hi message: hacker ko pata na chale ke email sahi tha ya password.
            $error = "Invalid email or password..";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<script>
window.addEventListener('pageshow', function () {
    const email = document.getElementById('email');
    const password = document.getElementById('password');
    const showPass = document.getElementById('showPass');

    email.value = '';
    password.value = '';
    showPass.checked = false;
});
</script>
<body>

<div class="box" id="loginBox">
    <h2>Welcome Back</h2>
    <p class="subtitle">Hospital Management System - Login</p>

    <?php if ($error != "") { ?>
        <div class="msg-error"><?php echo $error; ?></div>
    <?php } ?>

    <form action="" method="POST" id="loginForm" autocomplete="off">

        <label for="email">Email</label>
        <input type="email" name="email" id="email" autocomplete="off" required>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="pass-field" autocomplete="off" required>

        <label class="show-pass"><input type="checkbox" id="showPass"> Show Password</label>

        <button name="btn" class="btn">Login</button>
    </form>

    <p class="link-text">Don't have an account? <a href="register.php">Create one</a></p>
</div>

<script src="script.js"></script>

</body>
</html>
