<?php
include "db.php";

// Obtener datos del formulario
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
$password = $_POST["password"];

// ================================
// VALIDACIONES BÁSICAS
// ================================

if (empty($nombre) || empty($correo) || empty($password)) {
    header("Location: registro.php?error=Todos los campos son obligatorios");
    exit();
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: registro.php?error=El correo no tiene un formato válido");
    exit();
}


// ================================
// VALIDACIÓN AVANZADA DE CONTRASEÑA
// ================================

// Mínimo 8 caracteres
if (strlen($password) < 8) {
    header("Location: registro.php?error=La contraseña debe tener al menos 8 caracteres");
    exit();
}

// Al menos una mayúscula
if (!preg_match('/[A-Z]/', $password)) {
    header("Location: registro.php?error=La contraseña debe contener al menos una letra mayúscula");
    exit();
}

// Al menos un número
if (!preg_match('/[0-9]/', $password)) {
    header("Location: registro.php?error=La contraseña debe contener al menos un número");
    exit();
}

// Al menos un carácter especial
if (!preg_match('/[\W]/', $password)) {
    header("Location: registro.php?error=La contraseña debe tener un carácter especial como ! @ # $ % & *");
    exit();
}


// ================================
// VALIDAR SI EL CORREO YA ESTÁ REGISTRADO
// ================================

$sql_check = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
$sql_check->bind_param("s", $correo);
$sql_check->execute();
$sql_check->store_result();

if ($sql_check->num_rows > 0) {
    header("Location: registro.php?error=El correo ya está registrado");
    exit();
}


// ================================
// INSERTAR NUEVO USUARIO
// ================================

$passHash = password_hash($password, PASSWORD_BCRYPT);

$sql = $conexion->prepare("INSERT INTO usuarios (nombre, correo, password) VALUES (?, ?, ?)");
$sql->bind_param("sss", $nombre, $correo, $passHash);

if ($sql->execute()) {
    header("Location: registro.php?success=Usuario creado exitosamente");
    exit();
} else {
    header("Location: registro.php?error=Hubo un error al registrar al usuario");
    exit();
}


?>


