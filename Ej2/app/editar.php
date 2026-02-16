<?php
include("conexion.php");

$id = $_GET['id'];

if ($_POST) {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $edad = $_POST['edad'];

    $conn->query("UPDATE usuarios 
                  SET nombre='$nombre', email='$email', edad='$edad'
                  WHERE id=$id");

    header("Location: index.php");
}

$resultado = $conn->query("SELECT * FROM usuarios WHERE id=$id");
$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1 class="autor">Antía Loureiro Ferrío</h1>
<h1>Editar Usuario</h1>

<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required><br>
    Email: <input type="email" name="email" value="<?= $usuario['email'] ?>" required><br>
    Edad: <input type="number" name="edad" value="<?= $usuario['edad'] ?>" required><br>
    <button type="submit">Actualizar</button>
</form>

</body>
</html>