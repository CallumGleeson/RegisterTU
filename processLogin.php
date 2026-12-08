<?php
session_start();
include("dbcon.php");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "select * from users where username = '$username' and password = '$password'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

mysqli_close($conn);

if ($row) {
    $_SESSION['username'] = $row['username'];
    header("Location: viewStudents.php");
    exit;
}
?>
<html>
    <head>
      <title>RegisterTU - Staff Login</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-3">
            <div class="alert alert-danger">Wrong username or password.</div>
            <a href="login.html" class="btn btn-primary">Try again</a>
        </div>
    </body>
</html>
