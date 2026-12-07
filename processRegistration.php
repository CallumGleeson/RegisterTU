<?php
include("dbcon.php");

$firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
$lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$studentNo = mysqli_real_escape_string($conn, $_POST['studentNo']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);

$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
$validDob = $dobDate && $dobDate->Format('Y-m-d') === $dob && $dobDate <= new DateTime('today');

$sql = "Insert into students(first_name,last_name,email,student_no,dob) values('$firstName','$lastName','$email','$studentNo', '$dob')";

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
            if (!$validDob) {
              echo "<div class='alert alert-danger'>Please enter a valid date of birth that is not in the future.</div>";
            } elseif (mysqli_query($conn, $sql)) {
              echo "<div class='alert alert-success'>Thanks " . htmlspecialchars($_POST['firstName']) . ", you are now registered!</div>";
            } else {
              echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
            }

            mysqli_close($conn);
            ?>
            <a href="registerStudent.html" class="btn btn-primary">Register another student</a>
            <a href="students.php" class="btn btn-secondary">View students</a>
        </div>
    </body>
</html>
