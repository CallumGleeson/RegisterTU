<?php

include("dbcon.php");
date_default_timezone_set("Europe/Dublin");

$today = new DateTime("today");

$sql = "select student_id, first_name, last_name, email, student_no, dob from students order by student_id";
$result = mysqli_query($conn, $sql);

?>
<html>
<head>
<title>RegisterTU - Students</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

<h2>Registered students</h2>
<p>TU Dublin Blanchardstown</p>

<?php
if (!$result) {
    echo "<div class='alert alert-danger'>Could not load students.</div>";
} else {
?>

<table class="table table-striped table-hover">
  <tr class="table-dark">
    <th>ID</th>
    <th>First name</th>
    <th>Last name</th>
    <th>Email</th>
    <th>Student no.</th>
    <th>Date of birth</th>
    <th>Age</th>
  </tr>

<?php
    while ($row = mysqli_fetch_assoc($result)) {

        // work out the age with DateTime: difference between dob and today, in years
        if ($row['dob']) {
            $dob = new DateTime($row['dob']);
            $age = $dob->diff($today)->y;
            $dobText = $dob->format('d/m/Y');
        } else {
            $age = "Not given";
            $dobText = "-";
        }

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['student_no']) . "</td>";
        echo "<td>" . $dobText . "</td>";
        echo "<td>" . $age . "</td>";
        echo "</tr>";
    }
?>

</table>

<?php
}
mysqli_close($conn);
?>

<a href="registerStudent.html" class="btn btn-primary">Register a student</a>
<a href="courses.php" class="btn btn-secondary">View courses</a>

</div>
</body>
</html>
