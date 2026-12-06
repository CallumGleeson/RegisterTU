<?php
include("dbcon.php");

$sql = "select * from courses";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $courseId = $row['course_id'];
    $courseCode = $row['course_code'];
    $title = $row['title'];

    echo "<option value='$courseId'>$courseCode $title</option>";
}
?>
