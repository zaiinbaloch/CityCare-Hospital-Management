<?php
require_once 'admin_guard.php';
require_once '../db.php';

$my_id = $_SESSION['user_id'];

// ---------- Action 1: User ko delete karna ----------
if (isset($_POST['delete_user'])) {
    $uid = (int)$_POST['user_id'];

    // NAYI CHEEZ (Roman Urdu): Admin apne aap ko delete na kar sake, warna system mein koi admin hi nahi bachega.
    if ($uid == $my_id) {
        $_SESSION['flash_msg']  = "You cannot delete your own account.";
        $_SESSION['flash_type'] = "error";
    }
    else {
        $stmt = mysqli_prepare($con, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $uid);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            // Database mein ON DELETE CASCADE hai, is liye us user ki appointments/prescriptions khud delete ho gayin
            $_SESSION['flash_msg']  = "User deleted successfully (with his/her appointments).";
            $_SESSION['flash_type'] = "success";
        }
        else {
            $_SESSION['flash_msg']  = "User not found.";
            $_SESSION['flash_type'] = "error";
        }
        mysqli_stmt_close($stmt);
    }
    header("Location: users.php");
    exit();
}

// ---------- Action 2: User ka role badalna ----------
if (isset($_POST['change_role'])) {
    $uid     = (int)$_POST['user_id'];
    $newrole = $_POST['new_role'];

    if ($uid == $my_id) {
        $_SESSION['flash_msg']  = "You cannot change your own role.";
        $_SESSION['flash_type'] = "error";
    }
    else if ($newrole != "patient" && $newrole != "doctor" && $newrole != "admin") {
        $_SESSION['flash_msg']  = "Invalid role.";
        $_SESSION['flash_type'] = "error";
    }
    else {
        // NAYI CHEEZ (Roman Urdu): IF(shart, agar_sahi, agar_ghalat) MySQL ka if/else hai.
        // Agar naya role doctor hai aur specialization khali hai to "General Physician" daal do,
        // warna specialization jaisi thi waisi hi rehne do.
        $stmt = mysqli_prepare($con, "UPDATE users SET specialization = IF(? = 'doctor' AND specialization = '', 'General Physician', specialization), role = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssi", $newrole, $newrole, $uid);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $_SESSION['flash_msg']  = "Role updated to " . ucfirst($newrole) . ".";
        $_SESSION['flash_type'] = "success";
    }
    header("Location: users.php");
    exit();
}

// ---------- Search (URL se aata hai: users.php?q=ali) ----------
// Search form method="GET" hai, is liye text $_GET['q'] mein milta hai.
$q = isset($_GET['q']) ? trim($_GET['q']) : "";

// NAYI CHEEZ (Roman Urdu): LIKE '%ali%' ka matlab "jis mein kahin bhi ali likha ho". % ka matlab koi bhi text.
// Agar q khali ho to '%%' ban jata hai jo sab rows se match hota hai, yani saare users aate hain.
$like = "%" . $q . "%";

$stmt = mysqli_prepare($con, "SELECT id, full_name, email, phone, role, specialization, created_at FROM users WHERE full_name LIKE ? OR email LIKE ? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, "ss", $like, $like);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $fname, $email, $phone, $role, $spec, $created);

$count = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Hospital Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../style.css">
</head>
<body class="dash">

<?php require_once 'navbar.php'; ?>

<div class="container">
    <h2 class="left">Manage Users</h2>
    <p class="subtitle left">Search users, change roles or delete accounts</p>

    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($q); ?>">
        <button class="btn-sm">Search</button>
    </form>

    <div class="table-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Specialization</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>

            <?php while (mysqli_stmt_fetch($stmt)) { $count++; ?>
            <tr>
                <td><?php echo $id; ?></td>
                <td><?php echo htmlspecialchars($fname); ?></td>
                <td><?php echo htmlspecialchars($email); ?></td>
                <td><?php echo htmlspecialchars($phone); ?></td>
                <td><span class="badge badge-<?php echo $role; ?>"><?php echo ucfirst($role); ?></span></td>
                <td><?php echo ($spec != "") ? htmlspecialchars($spec) : "-"; ?></td>
                <td><?php echo $created; ?></td>
                <td>
                    <?php if ($id == $my_id) { ?>
                        (You)
                    <?php } else { ?>

                        <!-- Role badalne ka form -->
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                            <select name="new_role">
                                <option value="patient" <?php echo ($role == "patient") ? "selected" : ""; ?>>Patient</option>
                                <option value="doctor" <?php echo ($role == "doctor") ? "selected" : ""; ?>>Doctor</option>
                                <option value="admin" <?php echo ($role == "admin") ? "selected" : ""; ?>>Admin</option>
                            </select>
                            <button name="change_role" class="btn-sm">Update</button>
                        </form>

                        <!-- Delete ka form: script.js confirm box dikhati hai -->
                        <form method="POST" class="inline-form confirm-form" data-message="Delete this user and all his/her appointments? This cannot be undone.">
                            <input type="hidden" name="user_id" value="<?php echo $id; ?>">
                            <button name="delete_user" class="btn-sm btn-danger">Delete</button>
                        </form>

                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </table>

        <?php if ($count == 0) { ?>
            <p class="empty-text">No users found.</p>
        <?php } ?>
    </div>
</div>

<script src="../script.js"></script>
</body>
</html>
