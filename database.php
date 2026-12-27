<?php
$host = "db";
$username = "root";
$password = "rootPassword"; 
$dbname = "asg2034_1"; 

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "";
?>

<link rel="stylesheet" href="Theme.css">
