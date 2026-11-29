<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check Admin Login
if (
    !isset($_SESSION['admin_id']) ||
    !isset($_SESSION['admin_role']) ||
    !in_array($_SESSION['admin_role'], ['super_admin', 'admin'], true)
) {
    header("Location: login.php");
    exit;
}

// Validate Admin ID
if (!filter_var($_SESSION['admin_id'], FILTER_VALIDATE_INT)) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit;
}
