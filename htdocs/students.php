<?php
session_start();
include 'db.php';

/* =========================
   AUTH CHECK (ADMIN OR CLASS TEACHER)
========================= */
if (!isset($_SESSION['admin_id']) && !isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$isAdmin = isset($_SESSION['admin_id']);
$class_name = '';
$section = '';

/* =========================
   IF TEACHER → GET OWN CLASS
========================= */
if (!$isAdmin) {
    $teacher_id = (int)$_SESSION['teacher_id'];

    $res = mysqli_query($conn, "
        SELECT c.class_name, c.section
        FROM class_teachers ct
        JOIN classes c ON ct.class_id = c.id
        WHERE ct.teacher_id = $teacher_id
        LIMIT 1
    ");

    $row = mysqli_fetch_assoc($res);
    if (!$row) {
        die("Access denied. You are not assigned as class teacher.");
    }

    $class_name = $row['class_name'];
    $section    = $row['section'];
}

/* =========================
   ADD STUDENT
========================= */
if (isset($_POST['add'])) {
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $father = mysqli_real_escape_string($conn, $_POST['father']);
    $roll   = (int)$_POST['roll'];

    mysqli_query($conn, "
        INSERT INTO students (name, father_name, class, section, roll_no)
        VALUES ('$name', '$father', '$class_name', '$section', $roll)
    ");

    header("Location: students.php?success=added");
    exit;
}

/* =========================
   UPDATE STUDENT
========================= */
if (isset($_POST['update'])) {
    $id     = (int)$_POST['id'];
    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $father = mysqli_real_escape_string($conn, $_POST['father']);
    $roll   = (int)$_POST['roll'];

    mysqli_query($conn, "
        UPDATE students
        SET name='$name', father_name='$father', roll_no=$roll
        WHERE id=$id
          AND class='$class_name'
          AND section='$section'
    ");

    header("Location: students.php?success=updated");
    exit;
}

/* =========================
   DELETE STUDENT
========================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    mysqli_query($conn, "
        DELETE FROM students
        WHERE id=$id
          AND class='$class_name'
          AND section='$section'
    ");

    header("Location: students.php?success=deleted");
    exit;
}

/* =========================
   FETCH STUDENT FOR EDIT
========================= */
$editStudent = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $res = mysqli_query($conn, "
        SELECT *
        FROM students
        WHERE id=$id
          AND class='$class_name'
          AND section='$section'
    ");

    $editStudent = mysqli_fetch_assoc($res);
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

<h2>Manage Students</h2>
<p><b>Class:</b> <?= htmlspecialchars($class_name) ?> - <?= htmlspecialchars($section) ?></p>

<?php if (isset($_GET['success'])): ?>
<div class="success">
    Student <?= htmlspecialchars($_GET['success']) ?> successfully.
</div>
<?php endif; ?>

<!-- =========================
     ADD / EDIT FORM
========================= -->
<form method="post" class="form-inline">

    <?php if ($editStudent): ?>
        <input type="hidden" name="id" value="<?= $editStudent['id'] ?>">
    <?php endif; ?>

    <input name="name" placeholder="Student Name"
           value="<?= $editStudent['name'] ?? '' ?>" required>

    <input name="father" placeholder="Father Name"
           value="<?= $editStudent['father_name'] ?? '' ?>" required>

    <input value="<?= $class_name ?>" readonly>
    <input value="<?= $section ?>" readonly>

    <input name="roll" type="number" placeholder="Roll No"
           value="<?= $editStudent['roll_no'] ?? '' ?>" required>

    <?php if ($editStudent): ?>
        <button name="update">Update Student</button>
        <a href="students.php" class="btn-secondary">Cancel</a>
    <?php else: ?>
        <button name="add">Add Student</button>
    <?php endif; ?>

</form>

<hr>

<!-- =========================
     STUDENT LIST
========================= -->
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Father</th>
    <th>Roll No</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "
    SELECT *
    FROM students
    WHERE class='$class_name'
      AND section='$section'
    ORDER BY roll_no
");

while ($s = mysqli_fetch_assoc($res)):
?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['father_name']) ?></td>
    <td><?= $s['roll_no'] ?></td>
    <td>
        <a href="students.php?edit=<?= $s['id'] ?>">Edit</a> |
        <a href="students.php?delete=<?= $s['id'] ?>"
           onclick="return confirm('Delete this student?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

<br>
<a href="teacher_dashboard.php">⬅ Back to Dashboard</a>

</div>

<?php include 'includes/footer.php'; ?>
