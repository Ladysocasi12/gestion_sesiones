<?php
session_start();
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$id = $_GET["id"];

// Verificar que el usuario SOLO edite su propio perfil
if ($id != $_SESSION["usuario_id"]) {
    header("Location: usuarios.php?error=No puedes editar otros usuarios");
    exit();
}

$sql = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$sql->bind_param("i", $id);
$sql->execute();
$resultado = $sql->get_result();
$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card-edit">
    <h2 class="titulo-edit">Editar Información</h2>

    <!-- Mensajes -->
    <?php if (isset($_GET["error"])): ?>
        <div class="error-box"><?= $_GET["error"] ?></div>
    <?php endif; ?>

    <?php if (isset($_GET["success"])): ?>
        <div class="success-box"><?= $_GET["success"] ?></div>
    <?php endif; ?>

    <form action="procesar_edicion.php" method="POST" class="form-edit">
        
        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

        <label class="label-edit">Nombre</label>
        <input class="input-edit" type="text" name="nombre" value="<?= $usuario['nombre'] ?>" required>

        <label class="label-edit">Correo electrónico</label>
        <input class="input-edit" type="email" name="correo" value="<?= $usuario['correo'] ?>" required>

        <hr class="divider">

        <h3 class="subtitulo-edit">Cambiar contraseña (opcional)</h3>

        <input class="input-edit" type="password" name="password" id="password" placeholder="Nueva contraseña">

        <input class="input-edit" type="password" name="confirmar_password" id="confirmar_password" placeholder="Confirmar contraseña">

        <div class="password-rules rules-edit">
            <p id="rule1">• Mínimo 8 caracteres</p>
            <p id="rule2">• Al menos una letra mayúscula</p>
            <p id="rule3">• Al menos un número</p>
            <p id="rule4">• Al menos un carácter especial</p>
        </div>

        <button class="btn-edit" type="submit">Guardar cambios</button>
    </form>

    <a class="back-edit" href="usuarios.php">← Volver</a>
</div>

<script>
// VALIDACIÓN DE CONTRASEÑA EN TIEMPO REAL
document.getElementById("password").addEventListener("input", function () {
    let pass = this.value;

    document.getElementById("rule1").style.color = pass.length >= 8 ? "green" : "#555";
    document.getElementById("rule2").style.color = /[A-Z]/.test(pass) ? "green" : "#555";
    document.getElementById("rule3").style.color = /[0-9]/.test(pass) ? "green" : "#555";
    document.getElementById("rule4").style.color = /[\W]/.test(pass) ? "green" : "#555";
});
</script>

</body>
</html>


