<?php
// courseOptions.php - builds the <option> list for the course dropdown on the form.
// Included inside the <select> in registerStudent.php. Added in V3.
include("dbcon.php");

// get every course
$sql = "select * from courses";
$result = mysqli_query($conn, $sql);

// one <option> per course - the value is the course_id that gets saved
while ($row = mysqli_fetch_assoc($result)) {
    $courseId = $row['course_id'];
    $courseCode = $row['course_code'];
    $title = $row['title'];

    echo "<option value='$courseId'>$courseCode $title</option>";
}
?>
