<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   DELETE CLASS TEACHER
========================= */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    mysqli_query($conn, "DELETE FROM class_teachers WHERE id=$id");

    header("Location: assign_class_teacher.php");
    exit;
}

/* =========================
   FETCH FOR EDIT
========================= */
$editData = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $res = mysqli_query($conn,
        "SELECT * FROM class_teachers WHERE id=$id"
    );

    $editData = mysqli_fetch_assoc($res);
}

/* =========================
   ASSIGN / UPDATE
========================= */
if (isset($_POST['assign'])) {

    $class_id   = (int)$_POST['class_id'];
    $teacher_id = (int)$_POST['teacher_id'];

    if (!empty($_POST['edit_id'])) {
        // UPDATE
        $id = (int)$_POST['edit_id'];

        mysqli_query($conn,
            "UPDATE class_teachers
             SET class_id=$class_id, teacher_id=$teacher_id
             WHERE id=$id"
        );

        $success = "Class teacher updated successfully.";
    } else {
        // INSERT
        mysqli_query($conn,
            "INSERT INTO class_teachers (class_id, teacher_id)
             VALUES ($class_id, $teacher_id)"
        );

        $success = "Class teacher assigned successfully.";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

<h2>👨‍🏫 Assign Class Teacher</h2>
<a href="admin_dashboard.php" class="back-link">← Back</a>

<?php if (!empty($success)) { ?>
    <div class="success"><?= $success ?></div>
<?php } ?>

<form method="post">

    <?php if ($editData): ?>
        <input type="hidden" name="edit_id" value="<?= $editData['id'] ?>">
    <?php endif; ?>

    <!-- CLASS -->
    <label>Select Class</label>
    <select name="class_id" required>
        <option value="">-- Select Class --</option>
        <?php
        $classes = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name");
        while ($c = mysqli_fetch_assoc($classes)) {

            $selected = ($editData && $editData['class_id'] == $c['id']) ? 'selected' : '';

            echo "<option value='{$c['id']}' $selected>
                    Class {$c['class_name']} - {$c['section']}
                  </option>";
        }
        ?>
    </select>

    <!-- SEARCH TEACHER -->
    <label>Search Teacher</label>
    <input type="text" id="teacherSearch" placeholder="Type teacher name...">

    <!-- TEACHER LIST -->
    <label>Select Teacher</label>
    <select name="teacher_id" id="teacherList" size="5" required>
        <?php
        $teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY name");
        while ($t = mysqli_fetch_assoc($teachers)) {

            $selected = ($editData && $editData['teacher_id'] == $t['id']) ? 'selected' : '';

            echo "<option value='{$t['id']}' $selected>{$t['name']}</option>";
        }
        ?>
    </select>

    <button name="assign" class="btn-primary">
        <?= $editData ? 'Update' : 'Assign' ?>
    </button>

</form>

</div>

<!-- =========================
     LIST SECTION
========================= -->
<div class="card">

<h3>📋 Assigned Class Teachers</h3>

<input type="text" id="searchTable" placeholder="Search class or teacher..."
       style="width:100%; padding:8px; margin-bottom:10px;">

<table id="dataTable">
<tr>
    <th>Class</th>
    <th>Teacher</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"
    SELECT ct.id, c.class_name, c.section, t.name
    FROM class_teachers ct
    JOIN classes c ON ct.class_id=c.id
    JOIN teachers t ON ct.teacher_id=t.id
");

while ($r = mysqli_fetch_assoc($res)) {
?>
<tr>
    <td>Class <?= $r['class_name'] ?> (<?= $r['section'] ?>)</td>
    <td><?= $r['name'] ?></td>
    <td>
        <a href="?edit=<?= $r['id'] ?>">✏ Edit</a> |
        <a href="?delete=<?= $r['id'] ?>"
           onclick="return confirm('Delete this assignment?')">🗑 Delete</a>
    </td>
</tr>
<?php } ?>

</table>
</div>

<!-- =========================
     SEARCH SCRIPT
========================= -->
<script>
// teacher search
document.getElementById('teacherSearch').addEventListener('keyup', function () {
    let filter = this.value.toLowerCase();
    let options = document.getElementById('teacherList').options;

    for (let i = 0; i < options.length; i++) {
        options[i].style.display =
            options[i].text.toLowerCase().includes(filter) ? '' : 'none';
    }
});

// table search
document.getElementById("searchTable").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();

    document.querySelectorAll("#dataTable tr").forEach((row, index) => {
        if (index === 0) return;

        row.style.display = row.innerText.toLowerCase().includes(value)
            ? ""
            : "none";
    });
});
</script>

<?php include 'includes/footer.php'; ?>