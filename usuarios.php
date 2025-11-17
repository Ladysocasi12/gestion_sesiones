<?php
session_start();
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php?error=Debe iniciar sesión");
    exit();
}

$usuarioActual = $_SESSION["usuario_id"];

$consulta = $conexion->query("SELECT * FROM usuarios ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card-users">
    <h2>Gestión de Usuarios</h2>

    <div class="table-container">
        <table class="table-users">
            <tr>
                <th>id</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>

            <?php while ($fila = $consulta->fetch_assoc()): ?>
            <tr>
                <td><?= $fila["id"] ?></td>
                <td><?= $fila["nombre"] ?></td>
                <td><?= $fila["correo"] ?></td>

                <td>
                    <?php if ($fila["id"] == $usuarioActual): ?>

                        <a class="action-btn action-edit" 
                           href="editar.php?id=<?= $fila['id'] ?>">
                           ✏ Editar
                        </a>

                        <a class="action-btn action-delete"
                           href="eliminar.php?id=<?= $fila['id'] ?>"
                           onclick="return confirm('¿Seguro que deseas eliminar tu cuenta?')">
                           🗑 Eliminar
                        </a>

                    <?php else: ?>

                        <span class="disabled-btn">No permitido</span>

                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

    <a href="dashboard.php" class="btn-back-home">⬅ Volver al inicio</a>
</div>

</body>
</html>


