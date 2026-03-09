<?php
session_start();
include 'db.php';

$error = '';

if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $res = mysqli_query($conn,"
        SELECT id, name
        FROM teachers
        WHERE email = '$email'
          AND password = '$password'
        LIMIT 1
    ");

    if (mysqli_num_rows($res) === 1) {
        $teacher = mysqli_fetch_assoc($res);
        $_SESSION['teacher_id']   = $teacher['id'];
        $_SESSION['teacher_name'] = $teacher['name'];
        header("Location: teacher_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Login</title>
<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: linear-gradient(135deg, #2563eb, #1e40af);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-box {
    background: #fff;
    width: 360px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

.login-box h2 {
    margin-top: 0;
    text-align: center;
}

.login-box p {
    text-align: center;
    color: #555;
    margin-bottom: 20px;
}

.input-group {
    margin-bottom: 15px;
}

.input-group i {
    position: absolute;
    margin: 12px;
    color: #666;
}

.input-group input {
    width: 100%;
    padding: 10px 10px 10px 35px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 6px;
    background: #2563eb;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
}

button:hover {
    background: #1e40af;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 8px;
    border-radius: 6px;
    text-align: center;
    margin-bottom: 10px;
}

.footer {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
}

.footer a {
    color: #2563eb;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="login-box">
    <h2><i class="fa-solid fa-chalkboard-teacher"></i> Teacher Login</h2>
    <p>School ERP Portal</p>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button name="login">
            <i class="fa fa-sign-in-alt"></i> Login
        </button>
    </form>

    <div class="footer">
        <a href="login.php">Admin Login</a>
    </div>
</div>

</body>
</html>
