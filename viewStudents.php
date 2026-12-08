<!DOCTYPE html>
<html>
<head>
  <title>RegisterTU - Registered Students</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-4">

    <h2>Registered students</h2>
    <p>TU Dublin Blanchardstown</p>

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

  </div>
</body>
</html>
