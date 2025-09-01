<?php

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'onlineadmission';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Enable error reporting

$connection = mysqli_connect($host, $username, $password, $dbname);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: Set charset
mysqli_set_charset($connection, "utf8");
?>