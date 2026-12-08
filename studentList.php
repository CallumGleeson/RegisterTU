<?php
include("dbcon.php");

$sql = "SELECT students.*, courses.course_code FROM students INNER JOIN courses ON courses.course_id = students.course_id";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $firstName = $row['first_name'];
    $lastName = $row['last_name'];
    $email = $row['email'];
    $studentNo = $row['student_no'];
    $course = $row['course_code'];
    $registered = $row['registered_at'];

    echo "<tr><td>$firstName</td><td>$lastName</td><td>$email</td><td>$studentNo</td><td>$course</td><td>$registered</td></tr>";
}
?>
