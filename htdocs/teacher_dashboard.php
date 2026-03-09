<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];
$name = $_SESSION['teacher_name'];

/* CLASS TEACHER CHECK */
$classRes = mysqli_query($conn,
    "SELECT c.id, c.class_name, c.section
     FROM class_teachers ct
     JOIN classes c ON ct.class_id = c.id
     WHERE ct.teacher_id = $teacher_id"
);
$class = mysqli_fetch_assoc($classRes);
?>
<!DOCTYPE html>
<html>
<head>
<title>Teacher Dashboard</title>

<link rel="stylesheet" href="assets/style.css">
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f6f9;
}

.layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: #1f2937;
    color: #fff;
    padding: 20px;
}

.sidebar h2 {
    margin-top: 0;
    font-size: 20px;
    text-align: center;
}

.sidebar a {
    display: block;
    color: #d1d5db;
    text-decoration: none;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 6px;
}

.sidebar a:hover {
    background: #374151;
    color: #fff;
}

/* MAIN */
.main {
    flex: 1;
    padding: 25px;
}

/* HEADER */
.header {
    background: #fff;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.card h3 {
    margin-top: 0;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th, .table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}

.badge {
    background: #2563eb;
    color: #fff;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 13px;
}

/* DARK MODE READY */
@media (prefers-color-scheme: dark) {
    body { background:#111827; color:#e5e7eb; }
    .card, .header { background:#1f2937; }
    .table th, .table td { border-color:#374151; }
}
</style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2><i class="fa-solid fa-school"></i> Teacher</h2>

        <?php if ($class): ?>
            <a href="students.php"><i class="fa fa-users"></i> Manage Students</a>
            <a href="assign_subjects.php"><i class="fa fa-book"></i> Assign Subjects</a>
            <a href="copy_subjects.php"><i class="fa fa-copy"></i> Copy Subjects</a>
            <a href="assign_subject_teacher.php"><i class="fa fa-user-tie"></i> Assign Subject Teacher</a>
            <a href="attendance.php"><i class="fa fa-calendar-check"></i> Attendance</a>
            <a href="class_results.php"><i class="fa fa-print"></i> Print Results</a>
        <?php endif; ?>

        <hr>
        <a href="enter_marks.php"><i class="fa fa-pen"></i> Enter Marks</a>
        <a href="teacher_logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="header">
            <h2>Welcome, <?= htmlspecialchars($name) ?></h2>
            <span class="badge">Teacher Dashboard</span>
        </div>

        <?php if ($class): ?>
        <div class="card">
            <h3><i class="fa fa-chalkboard-teacher"></i> Class Teacher Responsibility</h3>
            <table class="table">
                <tr>
                    <th>Class</th>
                    <th>Section</th>
                </tr>
                <tr>
                    <td><?= htmlspecialchars($class['class_name']) ?></td>
                    <td><?= htmlspecialchars($class['section']) ?></td>
                </tr>
            </table>
        </div>
        <?php endif; ?>

        <div class="card">
            <h3><i class="fa fa-book-open"></i> Subject Teaching</h3>
            <p>You can enter marks for the subjects assigned to you.</p>
            <a href="enter_marks.php" class="badge">
                <i class="fa fa-pen"></i> Enter Marks
            </a>
        </div>

    </div>
</div>

</body>
</html>
