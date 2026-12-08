<?php
// studentList.php - prints one table row per registered student.
// Included inside the table in viewStudents.php. Added in V2, Age column added in V5.
include("dbcon.php");

// get every student together with their course code (join on course_id)
$sql = "SELECT students.*, courses.course_code FROM students INNER JOIN courses ON courses.course_id = students.course_id";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $firstName = $row['first_name'];
    $lastName = $row['last_name'];
    $email = $row['email'];
    $studentNo = $row['student_no'];
    $course = $row['course_code'];
    $registered = $row['registered_at'];

    // V5: work out the age from the date of birth with DateTime diff
    $age = "";
    if ($row['dob'] != null) {
        $dob = new DateTime($row['dob']);
        $today = new DateTime("today");
        $age = $dob->diff($today)->y;
    }

    // print the row
    echo "<tr><td>$firstName</td><td>$lastName</td><td>$email</td><td>$studentNo</td><td>$age</td><td>$course</td><td>$registered</td></tr>";
}
?>
