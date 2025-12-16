<?php
session_start();
require_once "../config/conexion.php";

if (
    !isset($_SESSION['import']['archivo_procesado']) ||
    $_SESSION['import']['archivo_procesado'] !== true
) {
    header('Location: paso2_procesar.php');
    exit;
}

$archivoSQL = __DIR__ . '/temp/backup_procesado.sql';

$resultado = [
    'exito' => false,
    'errores' => [],
    'sentencias' => 0
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!file_exists($archivoSQL)) {
        $resultado['errores'][] = 'No se encontró el archivo SQL procesado.';
    } else {

        try {
            $db = new Conexion();

            $sql = file_get_contents($archivoSQL);

            // Separar sentencias SQL por ;
            $sentencias = array_filter(array_map('trim', explode(';', $sql)));

            foreach ($sentencias as $sentencia) {
                if ($sentencia !== '') {
                    $db->exec($sentencia);
                    $resultado['sentencias']++;
                }
            }

            $resultado['exito'] = true;

            // Limpieza de sesión
            unset($_SESSION['import']);
        } catch (Exception $e) {
            $resultado['errores'][] = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Actualización – Paso 3</title>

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
            <span class="badge bg-success">Paso 1</span>
            <span class="badge bg-success">Paso 2</span>
            <span class="badge bg-primary">Paso 3</span>
        </div>

        <div class="card p-4 shadow-sm">

            <h5 class="mb-3">Paso 3 – Finalizar importación</h5>

            <p>
                Se ejecutarán los cambios en la base de datos.
                Esta acción no se puede deshacer.
            </p>

            <?php if (!$resultado['exito'] && empty($resultado['errores'])): ?>
                <form method="POST">
                    <button type="submit" class="btn btn-danger">
                        Ejecutar importación
                    </button>
                </form>
            <?php endif; ?>

            <?php if ($resultado['exito']): ?>
                <div class="alert alert-success mt-3">
                    <strong>Importación completada correctamente</strong><br>
                    Sentencias ejecutadas: <?= $resultado['sentencias'] ?>
                </div>

                <a href="../layout.php" class="btn btn-secondary mt-3">
                    Volver al panel
                </a>
            <?php endif; ?>

            <?php if (!empty($resultado['errores'])): ?>
                <div class="alert alert-danger mt-3">
                    <strong>Error durante la importación</strong><br>
                    <?php foreach ($resultado['errores'] as $error): ?>
                        <?= htmlspecialchars($error) ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

    </div>

</body>

</html>