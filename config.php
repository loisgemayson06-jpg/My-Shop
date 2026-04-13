<?php
//2. Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_shop";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>