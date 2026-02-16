<?php
$host = "db";
$usuario = "user";
$password = "password";
$base_datos = "crud_db";

$conn = new mysqli($host, $usuario, $password, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>