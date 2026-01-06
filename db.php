<?php
$conn = new mysqli("localhost", "root", "", "blood");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
