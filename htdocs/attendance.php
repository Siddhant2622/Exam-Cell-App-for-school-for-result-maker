<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   VERIFY CLASS TEACHER
========================= */
$classRes = mysqli_query($conn,
    "SELECT c.id, c.class_name, c.section
     FROM class_teachers ct
     JOIN classes c ON ct.class_id = c.id
     WHERE ct.teacher_id = $teacher_id
     LIMIT 1"
);

$class = mysqli_fetch_assoc($classRes);

if (!$class) {
    die("Only class teachers can update attendance.");
}

$class_id   = $class['id'];
$class_name = $class['class_name'];
$section    = $class['section'];

/* =========================
   SAVE ATTENDANCE
========================= */
if (isset($_POST['save'])) {

    foreach ($_POST['attendance'] as $student_id => $data) {

        $total   = (int) $data['total'];
        $present = (int) $data['present'];

        mysqli_query($conn,
            "INSERT INTO attendance (student_id, total_days, present_days)
             VALUES ($student_id, $total, $present)
             ON DUPLICATE KEY UPDATE
             total_days = $total,
             present_days = $present"
        );
    }

    header("Location: attendance.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-calendar-check"></i>
        Overall Attendance
    </h2>

    <p>
        <b>Class:</b>
        <?= htmlspecialchars($class_name) ?> – <?= htmlspecialchars($section) ?>
    </p>

</div>

<div class="card">

<form method="post">

<table>
<tr>
    <th>Roll</th>
    <th>Name</th>
    <th>Total Working Days</th>
    <th>Days Present</th>
</tr>

<?php
$students = mysqli_query($conn,
    "SELECT s.id, s.name, s.roll_no,
            a.total_days, a.present_days
     FROM students s
     LEFT JOIN attendance a ON s.id = a.student_id
     WHERE s.class = '$class_name'
       AND s.section = '$section'
     ORDER BY s.roll_no"
);

while ($s = mysqli_fetch_assoc($students)) {
?>
<tr>
    <td><?= $s['roll_no'] ?></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td>
        <input type="number"
               min="0"
               name="attendance[<?= $s['id'] ?>][total]"
               value="<?= $s['total_days'] ?>">
    </td>
    <td>
        <input type="number"
               min="0"
               name="attendance[<?= $s['id'] ?>][present]"
               value="<?= $s['present_days'] ?>">
    </td>
</tr>
<?php } ?>

</table>

<br>
<button name="save">
    <i class="fa-solid fa-save"></i> Save Attendance
</button>

</form>

</div>

<a href="teacher_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

<?php include 'includes/footer.php'; ?>
