<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "resume_builder";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
