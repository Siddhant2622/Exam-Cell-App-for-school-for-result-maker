<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>

<?php include 'includes/header.php'; ?>

<div class="card">

    <h2>Welcome, Admin 👋</h2>
    <p class="muted">Manage school ERP operations</p>

    <!-- 🔍 SEARCH BAR -->
    <input type="text"
           id="dashboardSearch"
           placeholder="Search modules..."
           style="width:100%; padding:10px; margin:15px 0;">

    <div class="dashboard-grid" id="dashboardGrid">

        <a href="teachers.php" class="dash-card">
            <i class="fa-solid fa-user-plus"></i>
            <h3>Teachers</h3>
            <p>Create & manage teachers</p>
        </a>

        <a href="classes.php" class="dash-card">
            <i class="fa-solid fa-school"></i>
            <h3>Classes</h3>
            <p>Create & manage classes</p>
        </a>

        <a href="subjects.php" class="dash-card">
            <i class="fa-solid fa-book"></i>
            <h3>Subjects</h3>
            <p>Add / manage subjects</p>
        </a>

        <a href="assign_class_teacher.php" class="dash-card">
            <i class="fa-solid fa-chalkboard-user"></i>
            <h3>Class Teachers</h3>
            <p>Assign class teachers</p>
        </a>

        <!-- 🚀 PROMOTE STUDENTS -->
        <form action="promote_students.php"
              method="post"
              class="dash-card danger-card"
              onsubmit="return confirm(
                'This will promote ALL students to next class.\n\n' +
                'Nursery → 1 → 2 → ... → 9 → 10\n' +
                '11 → 12\n\nContinue?'
              );">
            <button type="submit" style="all:unset; cursor:pointer; width:100%;">
                <i class="fa-solid fa-rocket"></i>
                <h3>Promote Students</h3>
                <p>Automatically promote all students</p>
            </button>
        </form>

    </div>

</div>

<style>
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 20px;
}

.dash-card {
    background: #1e1e2e;
    padding: 22px;
    border-radius: 12px;
    text-align: center;
    color: #fff;
    text-decoration: none;
    transition: 0.25s;
}

.dash-card i {
    font-size: 28px;
    margin-bottom: 10px;
    color: #4f8cff;
}

.dash-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.4);
}

.danger-card {
    background: linear-gradient(135deg,#b31217,#e52d27);
}

.danger-card i {
    color: #fff;
}
</style>

<script>
document.getElementById("dashboardSearch").addEventListener("keyup", function () {
    let value = this.value.toLowerCase();
    document.querySelectorAll("#dashboardGrid .dash-card").forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(value)
            ? ""
            : "none";
    });
});
</script>

<?php include 'includes/footer.php'; ?>
