<?php
$servername = "localhost";
$user = "root";
$pass = "";
$dbname = "carwash";
$conn = new mysqli($servername, $user, $pass, $dbname);

if (!$conn) {
   die(mysqli_error($conn));
}
?>