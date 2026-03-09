<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-user-shield"></i>
        Admin Dashboard
    </h2>

    <p class="muted">
        Welcome Admin. Manage classes, teachers and assignments.
    </p>

</div>

<div class="card">

    <div style="
        display:grid;
        grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
        gap:20px;
    ">

        <a href="classes.php" class="card" style="text-decoration:none;">
            <h3><i class="fa-solid fa-school"></i> Classes</h3>
            <p>Manage classes & sections</p>
        </a>

        <a href="teachers.php" class="card" style="text-decoration:none;">
            <h3><i class="fa-solid fa-chalkboard-teacher"></i> Teachers</h3>
            <p>Add & manage teachers</p>
        </a>

        <a href="assign_class_teacher.php" class="card" style="text-decoration:none;">
            <h3><i class="fa-solid fa-user-check"></i> Class Teacher</h3>
            <p>Assign class teachers</p>
        </a>

    </div>

</div>

<a href="logout.php" class="back-link">
    <i class="fa-solid fa-right-from-bracket"></i> Logout
</a>

<?php include 'includes/footer.php'; ?>
