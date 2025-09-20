<?php 
session_start();

// Database configuration
$host = "localhost";
$user = "root";
$password = "";
$dbname = "attendance_system";
$dsn = "mysql:host={$host};dbname={$dbname}";

// Attendance system configuration
define('TIME_IN_CUTOFF', '08:00:00'); // Students arriving after this time are marked as late

$pdo = new PDO($dsn,$user,$password);
$pdo->exec("SET time_zone = '+08:00';");

?>