<?php
session_start();
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$id = $_POST["id"];

// Seguridad: solo editar su propia cuenta
if ($id != $_SESSION["usuario_id"]) {
    header("Location: usuarios.php?error=No puedes editar otros usuarios");
    exit();
}

$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$password = $_POST["password"];
$confirmar = $_POST["confirmar_password"];

// Validación básica
if (empty($nombre) || empty($correo)) {
    header("Location: editar.php?id=$id&error=Todos los campos son obligatorios");
    exit();
}

// Validar correo duplicado
$sql_check = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
$sql_check->bind_param("si", $correo, $id);
$sql_check->execute();
$sql_check->store_result();

if ($sql_check->num_rows > 0) {
    header("Location: editar.php?id=$id&error=El correo ya está en uso");
    exit();
}

// SI EL USUARIO QUIERE CAMBIAR CONTRASEÑA
if (!empty($password)) {

    if ($password !== $confirmar) {
        header("Location: editar.php?id=$id&error=Las contraseñas no coinciden");
        exit();
    }

    // Validación fuerte de contraseña
    if (strlen($password) < 8) {
        header("Location: editar.php?id=$id&error=La contraseña debe tener al menos 8 caracteres");
        exit();
    }
    if (!preg_match('/[A-Z]/', $password)) {
        header("Location: editar.php?id=$id&error=Debe tener al menos una letra mayúscula");
        exit();
    }
    if (!preg_match('/[0-9]/', $password)) {
        header("Location: editar.php?id=$id&error=Debe contener al menos un número");
        exit();
    }
    if (!preg_match('/[\W]/', $password)) {
        header("Location: editar.php?id=$id&error=Debe incluir un carácter especial");
        exit();
    }

    // Crear hash seguro
    $hash = password_hash($password, PASSWORD_BCRYPT);

    $sql = $conexion->prepare("UPDATE usuarios SET nombre=?, correo=?, password=? WHERE id=?");
    $sql->bind_param("sssi", $nombre, $correo, $hash, $id);

} else {
    // SI NO CAMBIA CONTRASEÑA
    $sql = $conexion->prepare("UPDATE usuarios SET nombre=?, correo=? WHERE id=?");
    $sql->bind_param("ssi", $nombre, $correo, $id);
}

if ($sql->execute()) {
    header("Location: editar.php?id=$id&success=Datos actualizados correctamente");
} else {
    header("Location: editar.php?id=$id&error=No se pudo actualizar");
}


