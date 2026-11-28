<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "resto_db";

// CONNECT TO DATABASE
$conn = new mysqli($host, $username, $password, $database);

// CHECK CONNECTION
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>