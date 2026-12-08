<?php
// courses.php - staff-only page listing each course and how many days until term starts.
// Added in V5, login protection added in V6.
include("checkLogin.php");
include("dbcon.php");
date_default_timezone_set("Europe/Dublin");

$today = new DateTime("today");

// get the courses, soonest start date first
$sql = "select course_id, course_code, title, start_date from courses order by start_date";
$result = mysqli_query($conn, $sql);

?>
<html>
<head>
<title>RegisterTU - Courses</title>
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

<h2>Courses</h2>
<p>TU Dublin Blanchardstown</p>
<p>Logged in as <?php echo $_SESSION['username'];?></p>

<?php
if (!$result) {
    echo "<div class='alert alert-danger'>Could not load courses.</div>";
} else {
?>

<table class="table table-striped table-hover">
  <tr class="table-dark">
    <th>Course</th>
    <th>Start date</th>
    <th>Term starts</th>
  </tr>

<?php
    while ($row = mysqli_fetch_assoc($result)) {

        // work out how many days from today until the start date with DateTime diff
        $start = new DateTime($row['start_date']);
        $diff = $today->diff($start);
        $days = $diff->days;

        if ($diff->invert == 1) {
            $message = "Term has already started";
        } elseif ($days == 0) {
            $message = "Term starts today";
        } elseif ($days == 1) {
            $message = "1 day until term starts";
        } else {
            $message = $days . " days until term starts";
        }

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['course_code'] . ' ' . $row['title']) . "</td>";
        echo "<td>" . $start->format('d/m/Y') . "</td>";
        echo "<td>" . $message . "</td>";
        echo "</tr>";
    }
?>

</table>

<?php
}
mysqli_close($conn);
?>

<a href="viewStudents.php" class="btn btn-primary">View students</a>
<a href="registerStudent.php" class="btn btn-secondary">Register a student</a>
<a href="logout.php" class="btn btn-danger">Log out</a>

</div>
</body>
</html>
