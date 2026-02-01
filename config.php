<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "gym_mvp";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Database connection failed");
}
session_start();
?>
