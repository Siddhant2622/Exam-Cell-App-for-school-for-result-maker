<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   GET CLASS ASSIGNED TO TEACHER
========================= */
$classSql = "
SELECT c.class_name, c.section
FROM class_teachers ct
JOIN classes c ON ct.class_id = c.id
WHERE ct.teacher_id = $teacher_id
LIMIT 1
";

$classRes = mysqli_query($conn, $classSql);
if (!$classRes) {
    die("Database error while fetching class assignment");
}

$teacherClass = mysqli_fetch_assoc($classRes);
if (!$teacherClass) {
    die("You are not assigned as a class teacher.");
}

$class   = $teacherClass['class_name'];
$section = $teacherClass['section'];

/* =========================
   HANDLE TERM
========================= */
$term = '';
if (isset($_GET['term']) && $_GET['term'] !== '') {
    $term = strtoupper(trim($_GET['term']));
    $term = mysqli_real_escape_string($conn, $term);
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-chart-column"></i>
        Class Results
    </h2>

    <p>
        <b>Class:</b>
        <?= htmlspecialchars($class) ?> – <?= htmlspecialchars($section) ?>
    </p>

    <!-- =========================
         TERM SELECTION
    ========================= -->
    <form method="get" style="margin-top:15px;">
        <label><b>Select Term:</b></label>

        <select name="term" required>
            <option value="">-- Select Term --</option>
            <option value="TERM1" <?= ($term === 'TERM1') ? 'selected' : '' ?>>TERM-1</option>
            <option value="TERM2" <?= ($term === 'TERM2') ? 'selected' : '' ?>>TERM-2</option>
            <option value="FINAL" <?= ($term === 'FINAL') ? 'selected' : '' ?>>FINAL</option>
        </select>

        <button type="submit">
            <i class="fa-solid fa-eye"></i> View Result
        </button>
    </form>

</div>

<?php if ($term !== '') { ?>

<div class="card">

<table>
<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>Total Marks</th>
    <th>Action</th>
</tr>

<?php
$query = "
SELECT 
    st.id AS student_id,
    st.name,
    st.roll_no,
    COALESCE(SUM(
        COALESCE(m.pt,0) + COALESCE(m.internal,0) + COALESCE(m.term_exam,0)
    ), 0) AS total,
    COUNT(m.id) AS marks_count
FROM students st
LEFT JOIN marks m 
    ON st.id = m.student_id
   AND TRIM(UPPER(m.term)) = '$term'
WHERE st.class = '$class'
  AND st.section = '$section'
GROUP BY st.id
ORDER BY st.roll_no
";

$result = mysqli_query($conn, $query);
if (!$result) {
    die("Error fetching student results");
}

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?= htmlspecialchars($row['roll_no']) ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= (int) $row['total'] ?></td>
    <td>
        <?php if ($row['marks_count'] > 0) { ?>
            <a href="print_result.php?id=<?= $row['student_id'] ?>&term=<?= urlencode($term) ?>"
               target="_blank">
                <i class="fa-solid fa-print"></i> Print
            </a>
        <?php } else { ?>
            <span class="muted">Marks not entered</span>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</table>

</div>

<?php } ?>

<a href="teacher_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

<?php include 'includes/footer.php'; ?>
