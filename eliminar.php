<?php
session_start();
include "db.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$id = intval($_GET["id"]); // ← CONVERSIÓN NECESARIA

// Verificar que solo pueda borrar su propia cuenta
if ($id !== intval($_SESSION["usuario_id"])) {
    header("Location: usuarios.php?error=No puedes borrar otra cuenta");
    exit();
}

$sql = $conexion->prepare("DELETE FROM usuarios WHERE id=?");
$sql->bind_param("i", $id);

if ($sql->execute()) {
    session_destroy();
    header("Location: registro.php?success=Tu cuenta fue eliminada correctamente");
    exit();
} else {
    header("Location: usuarios.php?error=No se pudo eliminar la cuenta");
    exit();
}
?>


