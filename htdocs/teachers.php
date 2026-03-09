<?php
session_start();
include 'db.php';

/* =========================
   ADMIN ACCESS ONLY
========================= */
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$editTeacher = null;

/* =========================
   ADD TEACHER
========================= */
if (isset($_POST['add'])) {

    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    // prevent duplicate email
    $check = mysqli_query($conn,"
        SELECT id FROM teachers WHERE email = '$email' LIMIT 1
    ");

    if (mysqli_num_rows($check) > 0) {
        $error = "Email already exists.";
    } else {
        mysqli_query($conn,"
            INSERT INTO teachers (name, email, phone, password)
            VALUES ('$name','$email','$phone','$password')
        ");
        header("Location: teachers.php");
        exit;
    }
}

/* =========================
   DELETE TEACHER (SAFE)
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    // Optional: block delete if assigned as class teacher
    $check = mysqli_query($conn,"
        SELECT id FROM class_teachers WHERE teacher_id = $id LIMIT 1
    ");

    if (mysqli_num_rows($check) > 0) {
        $error = "Cannot delete. Teacher is assigned to a class.";
    } else {
        mysqli_query($conn,"DELETE FROM teachers WHERE id = $id");
        header("Location: teachers.php");
        exit;
    }
}

/* =========================
   FETCH TEACHER FOR EDIT
========================= */
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $res = mysqli_query($conn,"
        SELECT * FROM teachers WHERE id = $id
    ");
    $editTeacher = mysqli_fetch_assoc($res);
}

/* =========================
   UPDATE TEACHER
========================= */
if (isset($_POST['update'])) {

    $id       = (int) $_POST['id'];
    $name     = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    mysqli_query($conn,"
        UPDATE teachers
        SET name='$name',
            email='$email',
            phone='$phone',
            password='$password'
        WHERE id = $id
    ");

    header("Location: teachers.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Teachers</title>
<link rel="stylesheet" href="assets/style.css">

<style>
body { font-family: "Segoe UI", Arial, sans-serif; }
.container { max-width: 900px; margin: auto; }
.card {
    background:#fff;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}
table { width:100%; border-collapse:collapse; }
th, td { border:1px solid #ccc; padding:8px; text-align:center; }
input { padding:6px; width:100%; margin-bottom:8px; }
button { padding:8px 14px; }
.error {
    background:#fee2e2;
    color:#991b1b;
    padding:8px;
    border-radius:6px;
    margin-bottom:10px;
}
.actions a {
    margin: 0 4px;
}
</style>
</head>

<body>

<div class="container">

<h2>👨‍🏫 Manage Teachers</h2>

<?php if ($error): ?>
<div class="error"><?= $error ?></div>
<?php endif; ?>

<!-- =========================
     ADD / EDIT TEACHER
========================= -->
<div class="card">
<h3><?= $editTeacher ? 'Edit Teacher' : 'Add Teacher' ?></h3>

<form method="post">

<?php if ($editTeacher): ?>
<input type="hidden" name="id" value="<?= $editTeacher['id'] ?>">
<?php endif; ?>

<input name="name" placeholder="Teacher Name"
       value="<?= htmlspecialchars($editTeacher['name'] ?? '') ?>" required>

<input type="email" name="email" placeholder="Email (Login ID)"
       value="<?= htmlspecialchars($editTeacher['email'] ?? '') ?>" required>

<input name="phone" placeholder="Phone"
       value="<?= htmlspecialchars($editTeacher['phone'] ?? '') ?>" required>

<input name="password" placeholder="Password"
       value="<?= htmlspecialchars($editTeacher['password'] ?? '') ?>" required>

<?php if ($editTeacher): ?>
    <button name="update">Update Teacher</button>
    <a href="teachers.php">Cancel</a>
<?php else: ?>
    <button name="add">Add Teacher</button>
<?php endif; ?>

</form>
</div>

<!-- =========================
     TEACHERS LIST
========================= -->
<div class="card">
<h3>Teachers List</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Actions</th>
</tr>

<?php
$res = mysqli_query($conn,"
    SELECT id, name, email, phone
    FROM teachers
    ORDER BY id
");

while ($t = mysqli_fetch_assoc($res)):
?>
<tr>
    <td><?= $t['id'] ?></td>
    <td><?= htmlspecialchars($t['name']) ?></td>
    <td><?= htmlspecialchars($t['email']) ?></td>
    <td><?= htmlspecialchars($t['phone']) ?></td>
    <td class="actions">
        <a href="teachers.php?edit=<?= $t['id'] ?>">Edit</a> |
        <a href="teachers.php?delete=<?= $t['id'] ?>"
           onclick="return confirm('Delete this teacher?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

<a href="admin_dashboard.php">⬅ Back to Admin Dashboard</a>

</div>

</body>
</html>
