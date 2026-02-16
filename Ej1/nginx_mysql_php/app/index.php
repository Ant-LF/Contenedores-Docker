<?php
$conexion = new mysqli("mysql", "usuario", "usuario", "ejemplo");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "<h1>Conexión exitosa a MySQL desde PHP</h1>";
?>
