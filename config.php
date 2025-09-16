<?php
//connects to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "officer-handbook";

$mysqli = new mysqli($servername, $username, $password, $dbname);

// Errors
if($mysqli->connect_error) {
  echo "<b>Failed to connect to MySQL: </b>" . $mysqli->connect_error;
}
?>