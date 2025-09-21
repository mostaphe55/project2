<?php
// Start Session
session_start();


define('SITEURL', 'http://localhost:80/project2/'); 
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'menu');

// Database Connection
$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD) or die(mysqli_error($conn)); // Include $conn to get the connection error
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn)); // Same for selecting the database
?>