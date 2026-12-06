<?php
$conn = mysqli_connect("localhost", "root", "");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS hospital_db")) {
    die("Could not create database: " . mysqli_error($conn));
}

if (!mysqli_select_db($conn, "hospital_db")) {
    die("Could not select database: " . mysqli_error($conn));
}

mysqli_set_charset($conn, "utf8mb4");

$createUsersTable = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!mysqli_query($conn, $createUsersTable)) {
    die("Could not create users table: " . mysqli_error($conn));
}
?>