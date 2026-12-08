<!-- registerStudent.php - the student registration form. Sends everything to processRegistration.php.
     Added in V1, new fields in V4 (year, mode, modules, hours, rules) and V5 (date of birth). -->
<html>
    <head>
      <title>RegisterTU - Student Registration</title>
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
            <form method="POST" action="processRegistration.php">
                <h2>Register for 2026/27</h2>
                <p>TU Dublin Blanchardstown student registration</p>
                <!-- basic details -->
                First Name: <input type="text" id="firstName" class="form-control form-control-lg" placeholder="First Name" name="firstName" required/><br>
                Last Name: <input type="text" id="lastName" class="form-control form-control-lg" placeholder="Last Name" name="lastName" required/><br>
                Email: <input type="email" id="email" class="form-control form-control-lg" placeholder="Email" name="email" required/><br>
                Student Number: <input type="text" id="studentNo" class="form-control form-control-lg" placeholder="B00123456" name="studentNo" required/><br>
                <!-- V5: date of birth - a date picker -->
                Date of Birth: <input type="date" id="dob" class="form-control form-control-lg" name="dob" required/><br>
                Course: <select id="courseId" class="form-control form-control-lg" name="courseId" required>
                    <option value="">Choose a course</option>
                    <?php include("courseOptions.php");?>
                </select><br>

                <!-- V4: radio buttons - same name, so you can only pick one -->
                Year of Study:
                <input type="radio" name="yearOfStudy" value="1" required> 1
                <input type="radio" name="yearOfStudy" value="2"> 2
                <input type="radio" name="yearOfStudy" value="3"> 3
                <input type="radio" name="yearOfStudy" value="4"> 4
                <br><br>

                Study Mode:
                <input type="radio" name="studyMode" value="Full-time" required> Full-time
                <input type="radio" name="studyMode" value="Part-time"> Part-time
                <br><br>

                <!-- V4: checkboxes - the [] means PHP gets a list of every box ticked -->
                Optional Modules:<br>
                <input type="checkbox" name="modules[]" value="Web Development"> Web Development<br>
                <input type="checkbox" name="modules[]" value="Data Analytics"> Data Analytics<br>
                <input type="checkbox" name="modules[]" value="Entrepreneurship"> Entrepreneurship<br>
                <input type="checkbox" name="modules[]" value="Irish Language"> Irish Language<br>
                <br>

                <!-- V4: slider - oninput shows the number in the span as you move it -->
                Study Hours per Week: <span id="hoursValue">20</span>
                <input type="range" class="form-range" name="studyHours" min="0" max="40" value="20" oninput="hoursValue.innerHTML = this.value">
                <br><br>

                <!-- V4: required checkbox - the form won't send until it's ticked -->
                <input type="checkbox" name="agreedRules" value="1" required> I agree to the college rules
                <br><br>
                <input type="submit" class="form-control form-control-lg" value="Register">
            </form>
            <br>
            <a href="viewStudents.php">View registered students</a> |
            <a href="courses.php">View courses</a> |
            <a href="login.html">Staff login</a>
        </div>
    </body>
</html>
