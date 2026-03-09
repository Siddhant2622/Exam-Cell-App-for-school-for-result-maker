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
    die("Access denied. You are not a class teacher.");
}

$class_id   = $class['id'];
$class_name = $class['class_name'];

/* =========================
   COPY SUBJECTS
========================= */
if (isset($_POST['copy'])) {
    $from = $_POST['from_section'];
    $to   = $_POST['to_section'];

    $src = mysqli_query($conn,
        "SELECT cs.subject_id
         FROM class_subjects cs
         JOIN classes c ON cs.class_id = c.id
         WHERE c.class_name = '$class_name'
           AND c.section = '$from'"
    );

    $target = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM classes
         WHERE class_name = '$class_name'
           AND section = '$to'"
    ));

    if ($target) {
        while ($s = mysqli_fetch_assoc($src)) {
            mysqli_query($conn,
                "INSERT IGNORE INTO class_subjects (class_id, subject_id)
                 VALUES ({$target['id']}, {$s['subject_id']})"
            );
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-copy"></i>
        Copy Subjects (Same Class Only)
    </h2>

    <p>
        <b>Class:</b> <?= htmlspecialchars($class_name) ?>
    </p>

    <!-- =========================
         COPY FORM
    ========================= -->
    <form method="post" style="margin-top:15px;">

        <label><b>From Section:</b></label>
        <select name="from_section" required>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
        </select>

        <label style="margin-left:10px;"><b>To Section:</b></label>
        <select name="to_section" required>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
        </select>

        <button name="copy">
            <i class="fa-solid fa-clone"></i> Copy Subjects
        </button>
    </form>

</div>

<a href="teacher_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

<?php include 'includes/footer.php'; ?>
