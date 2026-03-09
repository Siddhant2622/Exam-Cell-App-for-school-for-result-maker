<?php
session_start();
include 'db.php';
include 'grade_helper.php';
require_once __DIR__ . '/mpdf/autoload.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

$student_id = (int) $_GET['id'];
$term       = trim($_GET['term']);

/* =========================
   FETCH STUDENT
========================= */
$student = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id")
);

if (!$student) {
    die("Invalid student.");
}

$class   = $student['class'];
$section = $student['section'];

/* =========================
   CALCULATE RANK
========================= */
$res = mysqli_query($conn, "
    SELECT st.id AS student_id,
           SUM(m.pt + m.internal + m.term_exam) AS total
    FROM students st
    JOIN marks m ON st.id = m.student_id
    WHERE st.class = '$class'
      AND st.section = '$section'
      AND m.term = '$term'
    GROUP BY st.id
    ORDER BY total DESC
");

$prevTotal = null;
$currentRank = 0;
$studentRank = '-';

foreach ($res as $i => $row) {
    if ($row['total'] !== $prevTotal) {
        $currentRank = $i + 1;
        $prevTotal = $row['total'];
    }
    if ($row['student_id'] == $student_id) {
        $studentRank = $currentRank;
        break;
    }
}

/* =========================
   BUILD PDF HTML
========================= */
$html = "
<style>
body {
    font-family: DejaVu Sans, Arial, sans-serif;
    font-size: 12px;
}
.page {
    width: 100%;
    padding: 20px;
}
.header {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
}
.school-name {
    font-size: 20px;
    font-weight: bold;
}
.subtitle {
    font-size: 12px;
}
.result-title {
    margin-top: 10px;
    font-size: 14px;
    font-weight: bold;
}
.student-info {
    margin-top: 15px;
    width: 100%;
}
.student-info td {
    padding: 4px;
}
table.marks {
    margin-top: 15px;
    width: 100%;
    border-collapse: collapse;
}
table.marks th, table.marks td {
    border: 1px solid #000;
    padding: 6px;
    text-align: center;
}
table.marks th {
    background: #f2f2f2;
}
.summary {
    margin-top: 10px;
}
.footer {
    margin-top: 50px;
    width: 100%;
}
.footer td {
    padding-top: 40px;
    text-align: center;
}
</style>

<div class='page'>

<div class='header'>
    <div class='school-name'>ABC PUBLIC SCHOOL</div>
    <div class='subtitle'>Affiliated to CBSE</div>
    <div class='result-title'>$term EXAMINATION RESULT</div>
</div>

<table class='student-info'>
<tr>
    <td><b>Name:</b> {$student['name']}</td>
    <td><b>Roll No:</b> {$student['roll_no']}</td>
</tr>
<tr>
    <td><b>Class:</b> $class - $section</td>
    <td><b>Section Rank:</b> $studentRank</td>
</tr>
</table>

<table class='marks'>
<tr>
    <th>Subject</th>
    <th>PT</th>
    <th>Internal</th>
    <th>$term</th>
    <th>Total</th>
</tr>
";

$total = 0;
$max   = 0;

$res = mysqli_query($conn, "
    SELECT s.subject_name, m.pt, m.internal, m.term_exam
    FROM marks m
    JOIN subjects_master s ON m.subject_id = s.id
    WHERE m.student_id = $student_id
      AND m.term = '$term'
");

while ($row = mysqli_fetch_assoc($res)) {
    $sum = $row['pt'] + $row['internal'] + $row['term_exam'];
    $total += $sum;
    $max += 100;

    $html .= "
    <tr>
        <td>{$row['subject_name']}</td>
        <td>{$row['pt']}</td>
        <td>{$row['internal']}</td>
        <td>{$row['term_exam']}</td>
        <td>$sum</td>
    </tr>";
}

$percentage = ($max > 0) ? ($total / $max) * 100 : 0;
$grade = getGrade($percentage);

$html .= "
<tr>
    <th colspan='4'>Grand Total</th>
    <th>$total</th>
</tr>
<tr>
    <th colspan='4'>Percentage</th>
    <th>" . number_format($percentage, 2) . "%</th>
</tr>
<tr>
    <th colspan='4'>Grade</th>
    <th>$grade</th>
</tr>
</table>

<table class='footer'>
<tr>
    <td>_________________________<br>Class Teacher</td>
    <td>_________________________<br>Principal</td>
</tr>
</table>

</div>
";

/* =========================
   GENERATE PDF
========================= */
$mpdf = new \Mpdf\Mpdf([
    'format' => 'A4',
    'margin_top' => 10,
    'margin_bottom' => 10
]);

$mpdf->WriteHTML($html);
$mpdf->Output($student['name'] . '_' . $term . '_Result.pdf', 'D');
