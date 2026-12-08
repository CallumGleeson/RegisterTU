<?php
// checkLogin.php - included at the top of every staff-only page.
// Sends you to the login page if you are not logged in (V6) or have been idle for 10 minutes (V7).
session_start();

// not logged in - go to the login page
if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit;
}

// V7: log out after 10 minutes (600 seconds) with no activity
if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > 600) {
    session_destroy();
    header("Location: login.html");
    exit;
}

// V7: remember the time of this page visit
$_SESSION['last_activity'] = time();
?>
