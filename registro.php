<!DOCTYPE html>
<html>
<head>
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Crear Cuenta</h2>

    <!-- MENSAJES -->
    <?php if (isset($_GET["error"])): ?>
        <div class="error-box">
            <?= $_GET["error"]; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET["success"])): ?>
        <div class="success-box">
            <?= $_GET["success"]; ?>
        </div>
    <?php endif; ?>


    <!-- FORMULARIO -->
    <form action="procesar_registro.php" method="POST">

        <input type="text" name="nombre" placeholder="Nombre completo" required>

        <input type="email" name="correo" placeholder="Correo electrónico" required>

        <input type="password" name="password" id="password" placeholder="Contraseña" required>

        <!-- BARRA DE FORTALEZA -->
        <div id="strength-bar">
            <div id="strength-level"></div>
        </div>
        <p id="strength-text" class="strength-label">Fortaleza: Muy débil</p>

        <!-- REGLAS ELEGANTES -->
        <div class="rules-box">
            <p id="rule1">• Mínimo 8 caracteres</p>
            <p id="rule2">• Al menos una letra mayúscula</p>
            <p id="rule3">• Al menos un número</p>
            <p id="rule4">• Al menos un carácter especial</p>
        </div>

        <button type="submit">Registrarse</button>
    </form>

    <a href="login.php">¿Ya tienes una cuenta? Iniciar sesión</a>
</div>


<!-- SCRIPT MEJORADO -->
<script>
document.getElementById("password").addEventListener("input", function() {
    const pass = this.value;

    // REGLAS
    let rule1 = pass.length >= 8;
    let rule2 = /[A-Z]/.test(pass);
    let rule3 = /[0-9]/.test(pass);
    let rule4 = /[\W]/.test(pass);

    document.getElementById("rule1").style.color = rule1 ? "green" : "#555";
    document.getElementById("rule2").style.color = rule2 ? "green" : "#555";
    document.getElementById("rule3").style.color = rule3 ? "green" : "#555";
    document.getElementById("rule4").style.color = rule4 ? "green" : "#555";

    // CALCULAR FORTALEZA
    let strength = 0;
    if (rule1) strength++;
    if (rule2) strength++;
    if (rule3) strength++;
    if (rule4) strength++;

    const bar = document.getElementById("strength-level");
    const text = document.getElementById("strength-text");

    switch(strength) {
        case 0:
        case 1:
            bar.style.width = "25%";
            bar.style.background = "#e74c3c";
            text.textContent = "Fortaleza: Muy débil";
            text.style.color = "#e74c3c";
            break;

        case 2:
            bar.style.width = "50%";
            bar.style.background = "#f1c40f";
            text.textContent = "Fortaleza: Débil";
            text.style.color = "#f39c12";
            break;

        case 3:
            bar.style.width = "75%";
            bar.style.background = "#3498db";
            text.textContent = "Fortaleza: Buena";
            text.style.color = "#2980b9";
            break;

        case 4:
            bar.style.width = "100%";
            bar.style.background = "#2ecc71";
            text.textContent = "Fortaleza: Excelente";
            text.style.color = "#27ae60";
            break;
    }

});
</script>

</body>
</html>


