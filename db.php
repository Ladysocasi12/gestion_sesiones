<?php
$conexion = new mysqli("localhost", "Lady", "LadySocasi2025", "login_db");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>

