<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   GET CLASS OF LOGGED-IN CLASS TEACHER
========================= */
$classTeacherRes = mysqli_query($conn, "
    SELECT c.id AS class_id, c.class_name, c.section
    FROM class_teachers ct
    JOIN classes c ON ct.class_id = c.id
    WHERE ct.teacher_id = $teacher_id
    LIMIT 1
");

$classTeacher = mysqli_fetch_assoc($classTeacherRes);

if (!$classTeacher) {
    die("You are not assigned as a class teacher.");
}

$class_id   = $classTeacher['class_id'];
$class_name = $classTeacher['class_name'];
$section    = $classTeacher['section'];

/* =========================
   DELETE ASSIGNMENT
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn, "DELETE FROM assign_subject_teacher WHERE id=$id AND class_id=$class_id");
    header("Location: assign_subject_teacher.php");
    exit;
}

/* =========================
   SAVE ASSIGNMENT
========================= */
if (isset($_POST['assign'])) {
    $subject_id = (int) $_POST['subject_id'];
    $assign_teacher_id = (int) $_POST['teacher_id'];

    $check = mysqli_query($conn, "
        SELECT id FROM assign_subject_teacher
        WHERE class_id=$class_id AND subject_id=$subject_id
    ");

    if (mysqli_num_rows($check) > 0) {
        $error = "This subject is already assigned.";
    } else {
        mysqli_query($conn, "
            INSERT INTO assign_subject_teacher (class_id, subject_id, teacher_id)
            VALUES ($class_id, $subject_id, $assign_teacher_id)
        ");
        $success = "Subject teacher assigned successfully.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

<h2>Assign Subject Teacher — <?= $class_name ?> (<?= $section ?>)</h2>

<a href="teacher_dashboard.php" class="btn">
    ⬅ Back to Dashboard
</a>

<?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
<?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

<hr>

<!-- SEARCH INPUTS -->
<input type="text" id="subjectSearch" placeholder="Search subject..." style="width:100%; padding:8px; margin-bottom:8px;">
<select name="subject_id" id="subjectSelect" form="assignForm" required style="width:100%; padding:8px;">
    <option value="">-- Select Subject --</option>
    <?php
    $subjects = mysqli_query($conn, "SELECT id, subject_name FROM subjects_master WHERE status=1 ORDER BY subject_name");
    while ($s = mysqli_fetch_assoc($subjects)) {
        echo "<option value='{$s['id']}'>{$s['subject_name']}</option>";
    }
    ?>
</select>

<br><br>

<input type="text" id="teacherSearch" placeholder="Search teacher..." style="width:100%; padding:8px; margin-bottom:8px;">
<select name="teacher_id" id="teacherSelect" form="assignForm" required style="width:100%; padding:8px;">
    <option value="">-- Select Teacher --</option>
    <?php
    $teachers = mysqli_query($conn, "SELECT id, name FROM teachers ORDER BY name");
    while ($t = mysqli_fetch_assoc($teachers)) {
        echo "<option value='{$t['id']}'>{$t['name']}</option>";
    }
    ?>
</select>

<form method="post" id="assignForm" style="margin-top:15px;">
    <button name="assign" class="btn btn-primary">
        ➕ Assign Subject Teacher
    </button>
</form>

</div>

<!-- ASSIGNED LIST -->
<div class="card">
<h3>Assigned Subject Teachers</h3>

<table>
<tr>
    <th>Subject</th>
    <th>Teacher</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn, "
    SELECT ast.id, s.subject_name, t.name
    FROM assign_subject_teacher ast
    JOIN subjects_master s ON ast.subject_id=s.id
    JOIN teachers t ON ast.teacher_id=t.id
    WHERE ast.class_id=$class_id
    ORDER BY s.subject_name
");

while ($row = mysqli_fetch_assoc($res)) {
    echo "<tr>
        <td>{$row['subject_name']}</td>
        <td>{$row['name']}</td>
        <td>
            <a href='assign_subject_teacher.php?delete={$row['id']}'
               onclick=\"return confirm('Delete this assignment?')\">
               ❌
            </a>
        </td>
    </tr>";
}
?>
</table>
</div>

<script>
function filterSelect(inputId, selectId) {
    const input = document.getElementById(inputId);
    const select = document.getElementById(selectId);

    input.addEventListener("keyup", function () {
        const filter = this.value.toLowerCase();
        Array.from(select.options).forEach((option, index) => {
            if (index === 0) return;
            option.style.display = option.text.toLowerCase().includes(filter) ? "" : "none";
        });
    });
}

filterSelect("subjectSearch", "subjectSelect");
filterSelect("teacherSearch", "teacherSelect");
</script>

<?php include 'includes/footer.php'; ?>
