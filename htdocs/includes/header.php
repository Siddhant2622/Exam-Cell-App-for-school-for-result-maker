<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>School ERP</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="navbar">
    <div class="logo">🏫 School ERP</div>
    <div class="nav-right">
        <?php if (isset($_SESSION['admin_id'])): ?>
            <span>Admin</span>
            <a href="logout.php">Logout</a>
        <?php elseif (isset($_SESSION['teacher_id'])): ?>
            <span><?= $_SESSION['teacher_name'] ?></span>
            <a href="teacher_logout.php">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
