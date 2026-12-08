<?php
// dbcon.php - connects to the registertu MySQL database. Every page that uses the
// database includes this file and then uses $conn.
// Change the password and port here to match your own MySQL (don't commit your own password).

// connection details
$servername = "localhost";
$username = "root";
$password = "Pass4!";
$dbname = "registertu";
$port = 3306;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

?>
