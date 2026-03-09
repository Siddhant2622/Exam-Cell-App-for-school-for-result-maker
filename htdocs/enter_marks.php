<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   GET ASSIGNED CLASSES & SUBJECTS
========================= */
$assignRes = mysqli_query($conn, "
    SELECT 
        c.class_name,
        c.section,
        ast.subject_id,
        s.subject_name
    FROM assign_subject_teacher ast
    JOIN classes c ON ast.class_id = c.id
    JOIN subjects_master s ON ast.subject_id = s.id
    WHERE ast.teacher_id = $teacher_id
      AND s.status = 1
");

$assignments = [];
while ($row = mysqli_fetch_assoc($assignRes)) {
    $assignments[] = $row;
}

/* =========================
   HANDLE SELECTION
========================= */
$class_name = '';
$section    = '';
$subject_id = '';
$term       = '';

if (!empty($_GET['class_subject'])) {
    [$class_name, $section, $subject_id] = explode('|', $_GET['class_subject']);
}

if (!empty($_GET['term'])) {
    $term = $_GET['term'];
}

/* =========================
   SAVE MARKS
========================= */
if (isset($_POST['save'])) {

    $class_name = $_POST['class_name'];
    $section    = $_POST['section'];
    $subject_id = (int) $_POST['subject_id'];
    $term       = $_POST['term'];

    foreach ($_POST['marks'] as $student_id => $m) {
        $pt        = (int) $m['pt'];
        $internal  = (int) $m['internal'];
        $term_exam = (int) $m['term_exam'];

        mysqli_query($conn, "
            INSERT INTO marks (student_id, subject_id, term, pt, internal, term_exam)
            VALUES ($student_id, $subject_id, '$term', $pt, $internal, $term_exam)
            ON DUPLICATE KEY UPDATE
                pt = VALUES(pt),
                internal = VALUES(internal),
                term_exam = VALUES(term_exam)
        ");
    }

    $success = "Marks saved successfully.";
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-pen-to-square"></i>
        Enter Marks
    </h2>

    <?php if (!empty($success)) { ?>
        <div class="success"><?= $success ?></div>
    <?php } ?>

    <!-- =========================
         SELECTION FORM
    ========================= -->
    <form method="get" style="margin-top:15px;">
        <label><b>Class & Subject:</b></label>
        <select name="class_subject" required>
            <option value="">-- Select --</option>
            <?php foreach ($assignments as $a): ?>
                <option value="<?= $a['class_name'] ?>|<?= $a['section'] ?>|<?= $a['subject_id'] ?>"
                    <?= ($class_name==$a['class_name'] && $section==$a['section'] && $subject_id==$a['subject_id'])?'selected':'' ?>>
                    <?= $a['class_name'] ?> (<?= $a['section'] ?>) - <?= $a['subject_name'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label style="margin-left:10px;"><b>Term:</b></label>
        <select name="term" required>
            <option value="">-- Select Term --</option>
            <option value="TERM1" <?= ($term=='TERM1')?'selected':'' ?>>TERM-1</option>
            <option value="TERM2" <?= ($term=='TERM2')?'selected':'' ?>>TERM-2</option>
            <option value="FINAL" <?= ($term=='FINAL')?'selected':'' ?>>FINAL</option>
        </select>

        <button type="submit">
            <i class="fa-solid fa-eye"></i> Load Students
        </button>
    </form>

</div>

<?php
if ($class_name && $section && $subject_id && $term):

$students = mysqli_query($conn, "
    SELECT id, roll_no, name
    FROM students
    WHERE class = '$class_name'
      AND section = '$section'
    ORDER BY roll_no
");
?>

<div class="card">

<form method="post">

<input type="hidden" name="class_name" value="<?= $class_name ?>">
<input type="hidden" name="section" value="<?= $section ?>">
<input type="hidden" name="subject_id" value="<?= $subject_id ?>">
<input type="hidden" name="term" value="<?= $term ?>">

<table>
<tr>
    <th>Roll No</th>
    <th>Name</th>
    <th>PT</th>
    <th>Internal</th>
    <th>Term Exam</th>
</tr>

<?php while ($st = mysqli_fetch_assoc($students)):

$old = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT pt, internal, term_exam
    FROM marks
    WHERE student_id = {$st['id']}
      AND subject_id = $subject_id
      AND term = '$term'
"));
?>
<tr>
    <td><?= $st['roll_no'] ?></td>
    <td><?= htmlspecialchars($st['name']) ?></td>
    <td><input type="number" min="0" name="marks[<?= $st['id'] ?>][pt]" value="<?= $old['pt'] ?? 0 ?>"></td>
    <td><input type="number" min="0" name="marks[<?= $st['id'] ?>][internal]" value="<?= $old['internal'] ?? 0 ?>"></td>
    <td><input type="number" min="0" name="marks[<?= $st['id'] ?>][term_exam]" value="<?= $old['term_exam'] ?? 0 ?>"></td>
</tr>
<?php endwhile; ?>

</table>

<br>
<button name="save">
    <i class="fa-solid fa-save"></i> Save Marks
</button>

</form>

</div>

<?php endif; ?>

<a href="teacher_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

<?php include 'includes/footer.php'; ?>
