<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "meeting_scheduler";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<p style='color:red;text-align:center'>Database Connection Failed: " . mysqli_connect_error() . "</p>");
}
?>
