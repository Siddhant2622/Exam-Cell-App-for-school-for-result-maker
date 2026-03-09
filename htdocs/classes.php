<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   ADD CLASS + SECTION
========================= */
if (isset($_POST['add'])) {
    $class   = $_POST['class'];
    $section = $_POST['section'];

    mysqli_query($conn,
        "INSERT INTO classes (class_name, section)
         VALUES ('$class','$section')"
    );

    header("Location: classes.php");
    exit;
}

/* =========================
   DELETE CLASS
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    mysqli_query($conn, "DELETE FROM classes WHERE id=$id");

    header("Location: classes.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>
        <i class="fa-solid fa-school"></i>
        Manage Classes & Sections
    </h2>

    <!-- =========================
         ADD CLASS FORM
    ========================= -->
    <form method="post" style="margin-top:15px;">
        <input type="text"
               name="class"
               placeholder="Class (e.g. 10)"
               required>

        <input type="text"
               name="section"
               placeholder="Section (A / B / C)"
               required>

        <button type="submit" name="add">
            <i class="fa-solid fa-plus"></i> Add Class
        </button>
    </form>

</div>

<div class="card">

    <h3><i class="fa-solid fa-list"></i> Class List</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Class</th>
            <th>Section</th>
            <th>Action</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "
            SELECT * FROM classes
            ORDER BY class_name, section
        ");

        while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['class_name']) ?></td>
            <td><?= htmlspecialchars($row['section']) ?></td>
            <td>
                <a href="classes.php?delete=<?= $row['id'] ?>"
                   onclick="return confirm('Delete this class?')">
                    <i class="fa-solid fa-trash"></i>
                </a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

<a href="admin_dashboard.php" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Back to Admin Dashboard
</a>

<?php include 'includes/footer.php'; ?>
