<?php
include("dbcon.php");

$firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
$lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$studentNo = mysqli_real_escape_string($conn, $_POST['studentNo']);
$courseId = mysqli_real_escape_string($conn, $_POST['courseId']);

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

$sql = "Insert into students(first_name,last_name,email,student_no,year_of_study,study_mode,modules,study_hours,agreed_rules,course_id) values('$firstName','$lastName','$email','$studentNo','$yearOfStudy','$studyMode','$modules','$studyHours','$agreedRules','$courseId')";

// echo $sql;
?>
<html>
    <head>
      <title>RegisterTU - Registration</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <body>
        <div class="container mt-3">
            <h2>Registration</h2>
            <?php
            if (mysqli_query($conn, $sql)) {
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
