<?php
session_start();
include 'db.php';

/* =========================
   AUTH CHECK
========================= */
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   CLASS TEACHER CHECK
========================= */
$classRes = mysqli_query($conn, "
    SELECT c.id, c.class_name, c.section
    FROM class_teachers ct
    JOIN classes c ON ct.class_id = c.id
    WHERE ct.teacher_id = $teacher_id
    LIMIT 1
");

$class = mysqli_fetch_assoc($classRes);

if (!$class) {
    die("Access denied. You are not a class teacher.");
}

$class_id   = (int) $class['id'];
$class_name = $class['class_name'];
$section    = $class['section'];

/* =========================
   DELETE SUBJECT (ONLY FROM OWN CLASS)
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    mysqli_query($conn, "
        DELETE FROM class_subjects
        WHERE id = $id
          AND class_id = $class_id
    ");

    header("Location: assign_subjects.php");
    exit;
}

/* =========================
   ASSIGN SUBJECT (ACTIVE ONLY)
========================= */
if (isset($_POST['assign'])) {
    $subject_id = (int) $_POST['subject_id'];

    mysqli_query($conn, "
        INSERT IGNORE INTO class_subjects (class_id, subject_id)
        VALUES ($class_id, $subject_id)
    ");

    header("Location: assign_subjects.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-book"></i>
        Assign Subjects to Your Class
    </h2>

    <p>
        <b>Class:</b>
        <?= htmlspecialchars($class_name) ?> – <?= htmlspecialchars($section) ?>
    </p>

    <!-- =========================
         SUBJECT ASSIGN FORM
    ========================= -->
    <form method="post" style="margin-top:15px;">
        <select name="subject_id" required>
            <option value="">Select Subject</option>
            <?php
            $subs = mysqli_query($conn, "
                SELECT id, subject_name
                FROM subjects_master
                WHERE status = 1
                ORDER BY subject_name
            ");

            while ($s = mysqli_fetch_assoc($subs)) {
                echo "<option value='{$s['id']}'>
                        {$s['subject_name']}
                      </option>";
            }
            ?>
        </select>

        <button name="assign">
            <i class="fa-solid fa-plus"></i> Assign Subject
        </button>
    </form>

</div>

<div class="card">

    <h3><i class="fa-solid fa-list"></i> Assigned Subjects</h3>

    <table>
        <tr>
            <th>Subject</th>
            <th>Action</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "
            SELECT cs.id, s.subject_name
            FROM class_subjects cs
            JOIN subjects_master s
                 ON cs.subject_id = s.id
                AND s.status = 1
            WHERE cs.class_id = $class_id
            ORDER BY s.subject_name
        ");

        while ($r = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $r['subject_name'] ?></td>
            <td>
                <a href="assign_subjects.php?delete=<?= $r['id'] ?>"
                   onclick="return confirm('Delete this subject from your class?')">
                    <i class="fa-solid fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

<a href="teacher_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

<?php include 'includes/footer.php'; ?>
