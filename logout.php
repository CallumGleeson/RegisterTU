<?php
// logout.php - ends the staff session and goes back to the login page.
// Added in V6.

session_start();
session_destroy();

header("Location: login.html");
exit;
