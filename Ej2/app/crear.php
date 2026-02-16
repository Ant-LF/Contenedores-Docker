<?php
include("conexion.php");

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $edad = $_POST['edad'];

    $conn->query("INSERT INTO usuarios (nombre, email, edad)
                  VALUES ('$nombre', '$email', '$edad')");

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1 class="autor">Antía Loureiro Ferrío</h1>
<h1>Crear Usuario</h1>

<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Email: <input type="email" name="email" required><br>
    Edad: <input type="number" name="edad" required><br>
    <button type="submit">Guardar</button>
</form>

</body>
</html>