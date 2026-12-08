<?php
// processLogin.php - checks the staff username and password from login.html.
// Right password: saves the username in the session and opens the students page.
// Wrong password: shows an error. Added in V6.
session_start();
include("dbcon.php");

// username is escaped for the SQL; the password is only checked by password_verify
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// find the staff user with this username
$sql = "select * from users where username = '$username'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

mysqli_close($conn);

// password_verify checks the typed password against the stored hash
if ($row && password_verify($password, $row['password_hash'])) {
    $_SESSION['username'] = $row['username'];
    header("Location: viewStudents.php");
    exit;
}
?>
<html>
    <head>
      <title>RegisterTU - Staff Login</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="css/style.css" rel="stylesheet">
    </head>
    <body>
      <!-- header bar with links to every page -->
      <div class="header">
        <span class="site-name">RegisterTU</span>
        <a href="registerStudent.php">Register</a>
        <a href="viewStudents.php">Students</a>
        <a href="courses.php">Courses</a>
        <a href="login.html">Staff login</a>
      </div>
        <div class="container mt-3">
            <div class="alert alert-danger">Wrong username or password.</div>
            <a href="login.html" class="btn btn-primary">Try again</a>
        </div>
    </body>
</html>
