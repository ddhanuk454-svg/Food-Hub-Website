<?php
session_start();

if (empty($_SESSION["is_admin"])) {
    header("Location: admin-login.php", true, 303);
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("X-Content-Type-Options: nosniff");

define("DRAZO_ADMIN_DASHBOARD", true);
require __DIR__ . "/admin-dashboard.php";
