<?php
session_start();

// Inicializar estado del importador si no existe
if (!isset($_SESSION['import'])) {
    $_SESSION['import'] = [
        'archivo_subido'    => false,
        'archivo_procesado' => false,
        'archivo_importado' => false,
    ];
}

$mensaje = '';
$error   = '';

// Procesar subida
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_FILES['backup_sql']) || $_FILES['backup_sql']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Debe seleccionar un archivo SQL válido.';
    } else {

        $archivo = $_FILES['backup_sql'];
        $nombre  = $archivo['name'];
        $tmp     = $archivo['tmp_name'];
        $tamano  = $archivo['size'];

        // Validar extensión
        if (strtolower(pathinfo($nombre, PATHINFO_EXTENSION)) !== 'sql') {
            $error = 'El archivo debe tener extensión .sql';
        }

        // Validar tamaño (ej: 50 MB)
        elseif ($tamano > 100 * 1024 * 1024) {
            $error = 'El archivo supera el tamaño máximo permitido (50 MB).';
        } else {
            $destino = __DIR__ . '/temp/backup_original.sql';

            // Crear carpeta si no existe
            if (!is_dir(__DIR__ . '/temp')) {
                mkdir(__DIR__ . '/temp', 0777, true);
            }

            if (move_uploaded_file($tmp, $destino)) {

                $_SESSION['import']['archivo_subido']    = true;
                $_SESSION['import']['archivo_procesado'] = false;
                $_SESSION['import']['archivo_importado'] = false;

                $mensaje = 'Archivo subido correctamente.';
            } else {
                $error = 'No se pudo guardar el archivo.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Actualización de Datos – Paso 1</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="container mt-5">

        <h2 class="mb-4 text-center">Actualización de Datos</h2>

        <!-- WIZARD -->
        <div class="mb-4 text-center">
            <span class="badge bg-primary">Paso 1</span>
            <span class="badge bg-secondary">Paso 2</span>
            <span class="badge bg-secondary">Paso 3</span>
        </div>

        <div class="card p-4 shadow-sm">

            <h5 class="mb-3">Paso 1 – Subir backup SQL</h5>

            <?php if ($mensaje): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Archivo backup (.sql)</label>
                    <input type="file"
                        name="backup_sql"
                        class="form-control"
                        accept=".sql"
                        required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="../layout.php" class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Subir archivo
                    </button>
                </div>

            </form>

        </div>

        <?php if ($_SESSION['import']['archivo_subido']): ?>
            <div class="text-end mt-3">
                <a href="paso2_procesar.php" class="btn btn-success">
                    Continuar al Paso 2 →
                </a>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>