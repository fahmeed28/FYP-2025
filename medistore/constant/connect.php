<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials
$localhost = "localhost";
$username = "root";
$password = "";

// Default database for login/registration
$dbname = "umarpharma";

// Use user-specific database if logged in and not admin
if (isset($_SESSION['userDb']) && !empty($_SESSION['userDb']) && isset($_SESSION['userId']) && $_SESSION['userId'] != 1) {
    $dbname = $_SESSION['userDb'];
}

// Create connection
$connect = new mysqli($localhost, $username, $password, $dbname);

// Check connection
if ($connect->connect_error) {
    die("Connection Failed : " . $connect->connect_error);
}
?>





