<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "game_store";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed");
}
?>
