<?php
session_start();
include 'db.php';
include 'grade_helper.php';

/* =========================
   ACCESS CONTROL
========================= */
if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

/* =========================
   VALIDATE STUDENT
========================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid student selected.");
}

$student_id = (int) $_GET['id'];

/* =========================
   FETCH STUDENT
========================= */
$studentRes = mysqli_query($conn,"
    SELECT name, class, section, roll_no
    FROM students
    WHERE id = $student_id
");

$student = mysqli_fetch_assoc($studentRes);
if (!$student) die("Student not found");

/* =========================
   FETCH ATTENDANCE
========================= */
$attRes = mysqli_query($conn,"
    SELECT total_days, present_days
    FROM attendance
    WHERE student_id = $student_id
");

$att = mysqli_fetch_assoc($attRes);
$total_days   = $att['total_days']   ?? 0;
$present_days = $att['present_days'] ?? 0;

$attendance_percent = ($total_days > 0)
    ? ($present_days / $total_days) * 100
    : 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Overall Yearly Result</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background:#f4f6f9;
}

.page {
    width: 210mm;
    min-height: 297mm;
    margin: auto;
    background: #fff;
    padding: 25px;
    border: 1px solid #000;
}

.header {
    text-align:center;
    border-bottom:2px solid #000;
    padding-bottom:10px;
}

.header h2 {
    margin:0;
    font-size:22px;
}

.header h3 {
    margin:5px 0 0;
    font-size:16px;
}

.info {
    margin-top:15px;
}

.info td {
    padding:5px;
}

table {
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th, td {
    border:1px solid #000;
    padding:7px;
    text-align:center;
}

th {
    background:#f0f0f0;
}

.footer {
    margin-top:50px;
    display:flex;
    justify-content:space-between;
}

@media print {
    body { background:none; }
}
</style>
</head>

<body>

<div class="page">

<div class="header">
    <h2>ABC PUBLIC SCHOOL</h2>
    <h3>ANNUAL ACADEMIC REPORT</h3>
</div>

<table class="info">
<tr>
    <td><b>Name:</b> <?= htmlspecialchars($student['name']) ?></td>
    <td><b>Roll No:</b> <?= htmlspecialchars($student['roll_no']) ?></td>
</tr>
<tr>
    <td><b>Class:</b> <?= htmlspecialchars($student['class']) ?> - <?= htmlspecialchars($student['section']) ?></td>
    <td>
        <b>Attendance:</b>
        <?= $present_days ?> / <?= $total_days ?>
        (<?= number_format($attendance_percent,2) ?>%)
    </td>
</tr>
</table>

<table>
<tr>
    <th>Subject</th>
    <th>Term I</th>
    <th>Term II</th>
    <th>Yearly Total</th>
</tr>

<?php
$total = 0;
$max   = 0;

$res = mysqli_query($conn,"
    SELECT s.subject_name,
           SUM(CASE WHEN TRIM(UPPER(m.term))='TERM1'
               THEN (m.pt + m.internal + m.term_exam) ELSE 0 END) AS t1,
           SUM(CASE WHEN TRIM(UPPER(m.term))='TERM2'
               THEN (m.pt + m.internal + m.term_exam) ELSE 0 END) AS t2
    FROM marks m
    JOIN subjects_master s ON m.subject_id = s.id
    WHERE m.student_id = $student_id
    GROUP BY s.id
");

while ($row = mysqli_fetch_assoc($res)) {
    $yearly = (int)$row['t1'] + (int)$row['t2'];
    $total += $yearly;
    $max   += 200;

    echo "<tr>
        <td>".htmlspecialchars($row['subject_name'])."</td>
        <td>{$row['t1']}</td>
        <td>{$row['t2']}</td>
        <td>$yearly</td>
    </tr>";
}

if ($max === 0) die("No marks entered.");

$percentage = ($total / $max) * 100;
$grade = getGrade($percentage);
?>

<tr>
    <th colspan="3">Grand Total</th>
    <th><?= $total ?></th>
</tr>
<tr>
    <th colspan="3">Percentage</th>
    <th><?= number_format($percentage,2) ?>%</th>
</tr>
<tr>
    <th colspan="3">Final Grade</th>
    <th><?= $grade ?></th>
</tr>
</table>

<div class="footer">
    <div>_____________________<br>Class Teacher</div>
    <div>_____________________<br>Principal</div>
</div>

</div>

</body>
</html>
