<?php
$conn = new mysqli("localhost", "root", "mysql", "411_final");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>