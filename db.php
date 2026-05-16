<?php
$host = 'localhost';
$user = 'root';
$password = ''; // Kosongkan jika guna XAMPP default
$dbname = 'Lab_5b';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>