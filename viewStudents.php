<?php
// viewStudents.php - staff-only page listing every registered student in a table.
// The rows come from studentList.php. Added in V2, login protection added in V6.
include("checkLogin.php");
?>
<!DOCTYPE html>
<html>
<head>
  <title>RegisterTU - Registered Students</title>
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
  <div class="container mt-4">

    <h2>Registered students</h2>
    <p>TU Dublin Blanchardstown</p>
    <p>Logged in as <?php echo $_SESSION['username'];?></p>

    <table class="table table-striped table-hover">
      <tr class="table-dark">
        <th>First name</th>
        <th>Last name</th>
        <th>Email</th>
        <th>Student no.</th>
        <th>Age</th>
        <th>Course</th>
        <th>Registered at</th>
      </tr>
      <?php include("studentList.php");?>
    </table>

    <a href="registerStudent.php" class="btn btn-primary">Register a student</a>
    <a href="courses.php" class="btn btn-secondary">View courses</a>
    <a href="logout.php" class="btn btn-danger">Log out</a>

  </div>
</body>
</html>
