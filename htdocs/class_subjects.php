<?php
session_start();
include 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: teacher_login.php");
    exit;
}

$teacher_id = (int) $_SESSION['teacher_id'];

/* =========================
   VERIFY CLASS TEACHER
========================= */
$res = mysqli_query($conn,
    "SELECT c.class_name, c.section
     FROM class_teachers ct
     JOIN classes c ON ct.class_id = c.id
     WHERE ct.teacher_id = $teacher_id
     LIMIT 1"
);

$class = mysqli_fetch_assoc($res);
if (!$class) {
    die("Not a class teacher.");
}

$class_name = $class['class_name'];
$section    = $class['section'];

/* =========================
   ADD SUBJECT
========================= */
if (isset($_POST['add'])) {
    $subject = $_POST['subject'];

    mysqli_query($conn,
        "INSERT INTO class_subjects
         (class, section, subject_name, teacher_id)
         VALUES ('$class_name','$section','$subject',$teacher_id)"
    );

    header("Location: class_subjects.php");
    exit;
}

/* =========================
   COPY SUBJECTS
========================= */
if (isset($_POST['copy'])) {
    $target_section = $_POST['target_section'];

    $subjects = mysqli_query($conn,
        "SELECT subject_name, teacher_id
         FROM class_subjects
         WHERE class='$class_name' AND section='$section'"
    );

    while ($s = mysqli_fetch_assoc($subjects)) {
        mysqli_query($conn,
            "INSERT INTO class_subjects
             (class, section, subject_name, teacher_id)
             VALUES ('$class_name','$target_section',
                     '{$s['subject_name']}',
                     {$s['teacher_id']})"
        );
    }

    header("Location: class_subjects.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-book-open"></i>
        Subjects — Class <?= htmlspecialchars($class_name) ?> <?= htmlspecialchars($section) ?>
    </h2>

    <!-- =========================
         ADD SUBJECT
    ========================= -->
    <form method="post" style="margin-top:15px;">
        <input type="text"
               name="subject"
               placeholder="Enter Subject Name"
               required>

        <button name="add">
            <i class="fa-solid fa-plus"></i> Add Subject
        </button>
    </form>

</div>

<div class="card">

    <h3><i class="fa-solid fa-copy"></i> Copy Subjects to Another Section</h3>

    <form method="post">
        <input type="text"
               name="target_section"
               placeholder="Target Section (A / B / C)"
               required>

        <button name="copy">
            <i class="fa-solid fa-clone"></i> Copy Subjects
        </button>
    </form>

</div>

<div class="card">

    <h3><i class="fa-solid fa-list"></i> Assigned Subjects</h3>

    <table>
        <tr>
            <th>Subject</th>
        </tr>

        <?php
        $res = mysqli_query($conn,
            "SELECT subject_name
             FROM class_subjects
             WHERE class='$class_name' AND section='$section'
             ORDER BY subject_name"
        );

        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>
                    <td>{$row['subject_name']}</td>
                  </tr>";
        }
        ?>
    </table>

</div>

<a href="teacher_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
</a>

<?php include 'includes/footer.php'; ?>
