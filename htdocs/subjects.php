<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';

/* =========================
   ADD SUBJECT
========================= */
if (isset($_POST['add'])) {
    $subject = trim($_POST['subject']);

    if ($subject !== '') {
        mysqli_query($conn,"
            INSERT INTO subjects_master (subject_name, status)
            VALUES ('" . mysqli_real_escape_string($conn, $subject) . "', 1)
        ");
        header("Location: subjects.php");
        exit;
    }
}

/* =========================
   SOFT DELETE SUBJECT (CORRECT)
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Safety: do not hide subject if marks exist
    $check = mysqli_query($conn,"
        SELECT id FROM marks WHERE subject_id = $id LIMIT 1
    ");

    if (mysqli_num_rows($check) > 0) {
        $error = "Cannot delete subject. Marks already exist.";
    } else {
        mysqli_query($conn,"
            UPDATE subjects_master
            SET status = 0
            WHERE id = $id
        ");
        header("Location: subjects.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/style.css">
<title>Subjects Master</title>

<style>
table { border-collapse: collapse; width: 60%; }
th, td { border: 1px solid #000; padding: 8px; text-align: center; }
.btn {
    padding: 5px 12px;
    border: 1px solid #000;
    background: #f2f2f2;
    text-decoration: none;
}
.error { color: red; font-weight: bold; }
</style>
</head>

<body>

<h2>Subjects Master</h2>

<?php if ($error): ?>
<p class="error"><?= $error ?></p>
<?php endif; ?>

<!-- ADD SUBJECT -->
<form method="post">
    <input name="subject" placeholder="Subject Name" required>
    <button name="add">Add Subject</button>
</form>

<hr>

<!-- ACTIVE SUBJECT LIST -->
<table>
<tr>
    <th>ID</th>
    <th>Subject</th>
    <th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"
    SELECT id, subject_name
    FROM subjects_master
    WHERE status = 1
    ORDER BY id
");

while ($row = mysqli_fetch_assoc($res)):
?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['subject_name']) ?></td>
    <td>
        <a class="btn"
           href="subjects.php?delete=<?= $row['id'] ?>"
           onclick="return confirm('Delete this subject?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="admin_dashboard.php">← Back</a>

</body>
</html>
