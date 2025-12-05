<?php
$host = "sql308.infinityfree.com";
$username = "if0_40555340";
$password = "7ObVskXJj72oEKn";
$database = "if0_40555340_gradingsystem";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>