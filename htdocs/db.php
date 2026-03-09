<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/* =========================
   DATABASE CONFIGURATION
========================= */

$host = "sql309.infinityfree.com";
$user = "if0_40999426";
$password = "7pWY4qI2geAmWj"; // exact control panel password
$database = "if0_40999426_school_result";

/* =========================
   DATABASE CONNECTION
========================= */

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
