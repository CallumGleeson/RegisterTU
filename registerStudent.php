<html>
    <head>
      <title>RegisterTU - Student Registration</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <body>
        <div class="container mt-3">
            <form method="POST" action="processRegistration.php">
                <h2>Register for 2026/27</h2>
                <p>TU Dublin Blanchardstown student registration</p>
                First Name: <input type="text" id="firstName" class="form-control form-control-lg" placeholder="First Name" name="firstName" required/><br>
                Last Name: <input type="text" id="lastName" class="form-control form-control-lg" placeholder="Last Name" name="lastName" required/><br>
                Email: <input type="email" id="email" class="form-control form-control-lg" placeholder="Email" name="email" required/><br>
                Student Number: <input type="text" id="studentNo" class="form-control form-control-lg" placeholder="B00123456" name="studentNo" required/><br>
                Course: <select id="courseId" class="form-control form-control-lg" name="courseId">
                    <option value="">Choose a course</option>
                    <?php include("courseOptions.php");?>
                </select><br>
                <input type="submit" class="form-control form-control-lg" value="Register">
            </form>
            <br>
            <a href="viewStudents.php">View registered students</a>
        </div>
    </body>
</html>
