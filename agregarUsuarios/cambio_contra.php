<?php
session_start();

if (!isset($_SESSION["username"])) {
header("Location: login.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow-sm">
                    <div class="card-body">

                        <h3 class="text-center mb-4">Cambiar Contraseña</h3>

                        <!-- Mensajes -->
                        <?php if (isset($_GET["ok"])): ?>
                            <div class="alert alert-success">Contraseña actualizada correctamente.</div>
                        <?php endif; ?>

                        <?php if (isset($_GET["error"])): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($_GET["error"]) ?></div>
                        <?php endif; ?>

                        <form action="procesar_cambio_contra.php" method="POST">

                            <!-- Contraseña actual -->
                            <div class="mb-3">
                                <label class="form-label">Contraseña actual:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="actual" class="form-control" required>
                                </div>
                            </div>

                            <!-- Nueva contraseña -->
                            <div class="mb-3">
                                <label class="form-label">Nueva contraseña:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                    <input type="password" name="nueva" id="nueva" class="form-control" required>
                                </div>
                            </div>

                            <!-- Repetir contraseña -->
                            <div class="mb-3">
                                <label class="form-label">Repetir nueva contraseña:</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                    <input type="password" name="repetir" id="repetir" class="form-control" required>
                                </div>
                                <small id="msg" class="text-danger" style="display:none;">Las contraseñas no coinciden</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-2">Actualizar Contraseña</button>

                        </form>

                        <div class="text-center mt-4">
                            <a href="../layout.php" class="btn btn-outline-secondary w-100">Volver</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Validación de coincidencia -->
    <script>
        const nueva = document.getElementById("nueva");
        const repetir = document.getElementById("repetir");
        const msg = document.getElementById("msg");

        repetir.addEventListener("input", () => {
            if (nueva.value !== repetir.value) {
                msg.style.display = "block";
            } else {
                msg.style.display = "none";
            }
        });
    </script>

</body>

</html>