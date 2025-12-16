<?php
// form_agregar_usuario.php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agregar Usuario</title>

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Agregar Usuario</h3>

                        <?php if (isset($_GET["ok"])): ?>
                            <div class="alert alert-success">
                                Usuario agregado correctamente.
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET["error"])): ?>
                            <div class="alert alert-danger">
                                Error: <?= htmlspecialchars($_GET["error"]) ?>
                            </div>
                        <?php endif; ?>

                        <form action="procesar_agregar_usuario.php" method="POST">

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label">Nombre de usuario:</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Contraseña:</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock"></i>
                                    </span>
                                    <input type="password" name="pass" class="form-control" required>
                                </div>
                            </div>

                            <!-- Role -->
                            <div class="mb-3">
                                <label class="form-label">Rol:</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-shield-check"></i>
                                    </span>
                                    <select name="role" class="form-select">
                                        <option value="1">Usuario</option>
                                        <option value="2">Administrador</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" name="btn_guardar" class="btn btn-primary w-100 mt-3">
                                Guardar Usuario
                            </button>

                        </form>

                        <div class="text-center mt-4">
                            <a href="../layout.php" class="btn btn-outline-secondary w-100">Volver al inicio</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>