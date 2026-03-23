<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$db = "api_libros";
$port = 3306;

$conn = new mysqli($host, $user, $password, $db, $port);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>