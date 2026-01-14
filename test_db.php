<?php
$conn = new mysqli("localhost", "root", "", "farmsmart");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
