<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Usuarios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1 class="autor">Antía Loureiro Ferrío</h1>
<h1>Listado de Usuarios</h1>
<a href="crear.php" class="create-btn">➕ Crear Usuario</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Edad</th>
        <th>Acciones</th>
    </tr>

<?php
$resultado = $conn->query("SELECT * FROM usuarios");

while($fila = $resultado->fetch_assoc()) {
    echo "<tr>
            <td>{$fila['id']}</td>
            <td>{$fila['nombre']}</td>
            <td>{$fila['email']}</td>
            <td>{$fila['edad']}</td>
            <td>
                <a href='editar.php?id={$fila['id']}' class='edit-btn'>✏️ Editar</a>
                <a href='eliminar.php?id={$fila['id']}' class='delete-btn'>❌ Eliminar</a>
            </td>
          </tr>";
}
?>

</table>
</body>
</html>