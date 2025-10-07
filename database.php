<?php
$servername = "localhost";
$username = "root";
$db_name = "db_crud";
$password = "";

$conn = new mysqli($servername, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Koneksi gagal: ". $conn->connect_error);
}
?>