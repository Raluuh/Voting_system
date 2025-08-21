<?php
// Database connection parameters
$host = "localhost";
$username = "root";
$password = "";
$database = "poltest";

// Create connection
$con = mysqli_connect($host, $username, $password, $database);

// Check connection
if (mysqli_connect_errno()) {
    die("Failed to connect to MySQL: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($con, "utf8");

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>