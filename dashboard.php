<?php
session_start();
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel de Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard">
    <h2>Bienvenido, <?php echo $_SESSION["usuario_nombre"]; ?></h2>
    <p>Has iniciado sesión correctamente.</p>

    <button onclick="window.location='logout.php'">Cerrar Sesión</button>
    <button onclick="window.location='usuarios.php'">Usuarios Registrados</button>

</div>

</body>
</html>

