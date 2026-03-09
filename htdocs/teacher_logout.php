<?php
session_start();

/* Clear all session data */
$_SESSION = [];

/* Destroy session */
session_destroy();

/* Redirect to teacher login */
header("Location: teacher_login.php");
exit;
