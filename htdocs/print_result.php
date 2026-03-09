<?php
session_start();
include 'db.php';
include 'grade_helper.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

/* =========================
   VALIDATE INPUT
========================= */
if (!isset($_GET['id'], $_GET['term']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$student_id = (int) $_GET['id'];
$term = strtoupper(trim($_GET['term']));
$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   FETCH STUDENT
========================= */
$studentRes = mysqli_query($conn,"
    SELECT id, name, roll_no, class, section
    FROM students
    WHERE id = $student_id
");

$student = mysqli_fetch_assoc($studentRes);
if (!$student) die("Student not found");

$student_class   = $student['class'];
$student_section = $student['section'];

/* =========================
   VERIFY CLASS TEACHER
========================= */
$teacherRes = mysqli_query($conn,"
    SELECT c.class_name, c.section
    FROM class_teachers ct
    JOIN classes c ON ct.class_id = c.id
    WHERE ct.teacher_id = $teacher_id
");

$teacher = mysqli_fetch_assoc($teacherRes);
if (!$teacher) die("Unauthorized");

/* =========================
   SECURITY CHECK
========================= */
if (
    $teacher['class_name'] !== $student_class ||
    $teacher['section'] !== $student_section
) {
    die("Unauthorized access");
}

/* =========================
   CALCULATE RANK
========================= */
$rankRes = mysqli_query($conn,"
    SELECT st.id AS student_id,
           SUM(COALESCE(m.pt,0)+COALESCE(m.internal,0)+COALESCE(m.term_exam,0)) AS total
    FROM students st
    JOIN marks m ON st.id = m.student_id
    WHERE st.class = '$student_class'
      AND st.section = '$student_section'
      AND TRIM(UPPER(m.term)) = '$term'
    GROUP BY st.id
    ORDER BY total DESC
");

$rank = 0;
$currentRank = 0;
$prevTotal = null;
$studentRank = '-';

while ($row = mysqli_fetch_assoc($rankRes)) {
    $rank++;
    if ($row['total'] != $prevTotal) {
        $currentRank = $rank;
        $prevTotal = $row['total'];
    }
    if ($row['student_id'] == $student_id) {
        $studentRank = $currentRank;
        break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Print Result</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background:#f4f6f9;
}

.print-btn {
    margin: 15px;
    padding: 8px 16px;
    font-size: 14px;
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
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
}

.header h2 {
    margin: 0;
    font-size: 22px;
}

.header p {
    margin: 3px 0;
    font-size: 13px;
}

.student-info {
    margin-top: 15px;
    width: 100%;
}

.student-info td {
    padding: 4px;
}

table {
    width:100%;
    border-collapse:collapse;
    margin-top:12px;
}

th, td {
    border:1px solid #000;
    padding:6px;
    text-align:center;
}

th {
    background:#f0f0f0;
}

.footer {
    margin-top: 50px;
    display:flex;
    justify-content:space-between;
}

@media print {
    body {
        background: none;
    }
    .print-btn {
        display:none;
    }
}
</style>
</head>

<body>

<button class="print-btn" onclick="window.print()">🖨 Print</button>

<div class="page">

<div class="header">
    <h2>ABC PUBLIC SCHOOL</h2>
    <p>Affiliated to CBSE</p>
    <p><b><?= htmlspecialchars($term) ?> Examination Result</b></p>
</div>

<table class="student-info">
<tr>
    <td><b>Name:</b> <?= htmlspecialchars($student['name']) ?></td>
    <td><b>Roll No:</b> <?= htmlspecialchars($student['roll_no']) ?></td>
</tr>
<tr>
    <td><b>Class:</b> <?= htmlspecialchars($student_class) ?> - <?= htmlspecialchars($student_section) ?></td>
    <td><b>Section Rank:</b> <?= $studentRank ?></td>
</tr>
</table>

<table>
<tr>
    <th>Subject</th>
    <th>PT</th>
    <th>Internal</th>
    <th>Term Exam</th>
    <th>Total</th>
</tr>

<?php
$total = 0;
$max = 0;

$marksRes = mysqli_query($conn,"
    SELECT s.subject_name, m.pt, m.internal, m.term_exam
    FROM marks m
    JOIN subjects_master s ON m.subject_id = s.id
    WHERE m.student_id = $student_id
      AND TRIM(UPPER(m.term)) = '$term'
");

while ($row = mysqli_fetch_assoc($marksRes)) {
    $sum = $row['pt'] + $row['internal'] + $row['term_exam'];
    $total += $sum;
    $max += 100;
?>
<tr>
    <td><?= htmlspecialchars($row['subject_name']) ?></td>
    <td><?= $row['pt'] ?></td>
    <td><?= $row['internal'] ?></td>
    <td><?= $row['term_exam'] ?></td>
    <td><?= $sum ?></td>
</tr>
<?php } ?>

<?php
$percentage = ($max > 0) ? ($total / $max) * 100 : 0;
$grade = getGrade($percentage);
?>

<tr>
    <th colspan="4">Grand Total</th>
    <th><?= $total ?></th>
</tr>
<tr>
    <th colspan="4">Percentage</th>
    <th><?= number_format($percentage,2) ?>%</th>
</tr>
<tr>
    <th colspan="4">Grade</th>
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
