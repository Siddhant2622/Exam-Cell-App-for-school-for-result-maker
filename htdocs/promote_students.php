<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

/*
 Promotion Rules:
 Nursery → 1
 1–8 → +1
 9 → 10
 11 → 12
 10, 12 → NOT promoted
*/

// Fetch all students
$res = mysqli_query($conn, "SELECT id, class FROM students");

$promoted = 0;

while ($row = mysqli_fetch_assoc($res)) {

    $id    = $row['id'];
    $class = $row['class'];

    $newClass = null;

    // Nursery → 1
    if (strtolower($class) === 'nursery') {
        $newClass = '1';
    }
    // 1 to 8 → next class
    elseif (is_numeric($class) && $class >= 1 && $class <= 8) {
        $newClass = (string)($class + 1);
    }
    // 9 → 10
    elseif ($class == 9) {
        $newClass = '10';
    }
    // 11 → 12
    elseif ($class == 11) {
        $newClass = '12';
    }

    // Update only if promotion applies
    if ($newClass !== null) {
        mysqli_query($conn,
            "UPDATE students SET class='$newClass' WHERE id=$id"
        );
        $promoted++;
    }
}

// Success message
$_SESSION['promotion_success'] =
    "$promoted students promoted successfully.";

header("Location: admin_dashboard.php");
exit;
