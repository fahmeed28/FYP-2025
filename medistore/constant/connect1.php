<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";

// Default database for login/registration
$dbname = "umarpharma";

// Use user-specific database if logged in
if (isset($_SESSION['userDb'])) {
    $dbname = $_SESSION['userDb'];
}

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>