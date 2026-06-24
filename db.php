<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "project";

// Create connection
$conn = new mysqli($host, $user, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $database";

if ($conn->query($sql) === FALSE) {
    die("Database Error: " . $conn->error);
}

// Select database
$conn->select_db($database);

// Create users table
$table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($table) === FALSE) {
    die("Table Error: " . $conn->error);
}

?>