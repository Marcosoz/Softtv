<?php 
require_once "config/config.php";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/login.css">
</head>

<body>

    <div class="login-container">
        <form action="login/validar_login.php" method="POST" class="login-card">
            <h2>Bienvenido</h2>
            <p class="subtitle">Accedé a tu cuenta</p>

            <input type="text" name="username" placeholder="Usuario" required>
            <input type="password" name="pass" placeholder="Contraseña" required>

            <button type="submit" name="btn_login">Ingresar</button>

            <?php if (isset($_SESSION["error_login"])): ?>
                <div class="error"><?= $_SESSION["error_login"]; ?></div>
                <?php unset($_SESSION["error_login"]); ?>
            <?php endif; ?>
        </form>
    </div>

</body>

</html>