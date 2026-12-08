<?php
// processRegistration.php - receives the registration form, checks the date of birth,
// and saves the student with insert into. Shows a success or error message.
// Added in V1, new fields added in V4 and V5.
include("dbcon.php");
date_default_timezone_set("Europe/Dublin");

// text fields - escaped so quotes like O'Brien can't break the SQL
$firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
$lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$studentNo = mysqli_real_escape_string($conn, $_POST['studentNo']);
$courseId = mysqli_real_escape_string($conn, $_POST['courseId']);

// V5: date of birth - check it is a real date (YYYY-MM-DD) and not in the future
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
$validDob = $dobDate && $dobDate->format('Y-m-d') === $dob && $dobDate <= new DateTime('today');

// V4: radio buttons and slider
$yearOfStudy = mysqli_real_escape_string($conn, $_POST['yearOfStudy']);
$studyMode = mysqli_real_escape_string($conn, $_POST['studyMode']);
$studyHours = mysqli_real_escape_string($conn, $_POST['studyHours']);

// V4: modules - join the ticked boxes into one string, e.g. "Web Development, Irish Language"
$modules = "";
if (isset($_POST['modules'])) {
    $modules = implode(", ", $_POST['modules']);
}
$modules = mysqli_real_escape_string($conn, $modules);

// V4: rules checkbox - 1 if ticked, 0 if not
$agreedRules = 0;
if (isset($_POST['agreedRules'])) {
    $agreedRules = 1;
}

// build the insert with every field
$sql = "Insert into students(first_name,last_name,email,student_no,dob,year_of_study,study_mode,modules,study_hours,agreed_rules,course_id) values('$firstName','$lastName','$email','$studentNo','$dob','$yearOfStudy','$studyMode','$modules','$studyHours','$agreedRules','$courseId')";

// echo $sql;
?>
<html>
    <head>
      <title>RegisterTU - Registration</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="css/style.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
            <h2>Registration</h2>
            <?php
            // bad date of birth -> error; otherwise run the insert and show the result
            if (!$validDob) {
              echo "<div class='alert alert-danger'>Please enter a valid date of birth that is not in the future.</div>";
            } elseif (mysqli_query($conn, $sql)) {
              echo "<div class='alert alert-success'>Thanks " . htmlspecialchars($_POST['firstName']) . ", you are now registered!</div>";
            } else {
              echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
            }

            mysqli_close($conn);
            ?>
            <a href="registerStudent.php" class="btn btn-primary">Register another student</a>
            <a href="viewStudents.php" class="btn btn-secondary">View registered students</a>
        </div>
    </body>
</html>
