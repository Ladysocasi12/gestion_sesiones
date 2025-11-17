<!DOCTYPE html>
<html>
<head>
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Iniciar Sesión</h2>

    <form action="procesar_login.php" method="POST">
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>
    </form>

    <a href="registro.php">Crear nuevo usuario</a>
</div>

</body>
</html>
