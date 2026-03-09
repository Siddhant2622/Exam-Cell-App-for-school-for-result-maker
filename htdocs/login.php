<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ADMIN LOGIN
    $admin = mysqli_query($conn,
        "SELECT * FROM admins WHERE email='$email' AND password='$password'"
    );

    if (mysqli_num_rows($admin) === 1) {
        $row = mysqli_fetch_assoc($admin);
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_name'] = $row['name'];
        header("Location: admin_dashboard.php");
        exit;
    }

    // TEACHER LOGIN
    $teacher = mysqli_query($conn,
        "SELECT * FROM teachers WHERE email='$email' AND password='$password'"
    );

    if (mysqli_num_rows($teacher) === 1) {
        $row = mysqli_fetch_assoc($teacher);
        $_SESSION['teacher_id'] = $row['id'];
        $_SESSION['teacher_name'] = $row['name'];
        header("Location: teacher_dashboard.php");
        exit;
    }

    $error = "Invalid email or password";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>School ERP Login</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div style="
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
">

<div class="card" style="max-width:380px; width:100%;">

    <h2 style="text-align:center;">
        <i class="fa-solid fa-school"></i><br>
        School ERP Login
    </h2>

    <p class="muted" style="text-align:center;">
        Admin & Teacher Access
    </p>

    <?php if (!empty($error)) { ?>
        <div class="error" style="margin-top:10px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php } ?>

    <form method="post" style="margin-top:20px;">

        <input type="email"
               name="email"
               placeholder="Email address"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" style="width:100%; margin-top:10px;">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>

    </form>

</div>

</div>

</body>
</html>
