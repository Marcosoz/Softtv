<?php
session_start();

if (
    !isset($_SESSION['import']['archivo_subido']) ||
    $_SESSION['import']['archivo_subido'] !== true
) {
    header('Location: paso1_subir.php');
    exit;
}

$archivoOrigen   = __DIR__ . '/temp/backup_original.sql';
$archivoDestino  = __DIR__ . '/temp/backup_procesado.sql';

$tablasPermitidas = [
    'abonado',
    'asistencia_abonado',
    'contrato',
    'estado_ab',
    'fibra_abonado',
    'regdiarioabonados',
    'ss_fibra_digital',
];

$resultado = [
    'insert_copiados' => [],
    'errores' => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!file_exists($archivoOrigen)) {
        $resultado['errores'][] = 'No se encontró el archivo original.';
    } else {

        $lineas = file($archivoOrigen, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $sqlFinal = [];
        $sqlFinal[] = "SET FOREIGN_KEY_CHECKS = 0;";

        // 1. TRUNCATE TABLE
        foreach ($tablasPermitidas as $tabla) {
            $sqlFinal[] = "TRUNCATE TABLE `$tabla`;";
        }

        // 2. INSERTS
        foreach ($lineas as $linea) {

            foreach ($tablasPermitidas as $tabla) {

                // Coincide con INSERT INTO `tabla` o INSERT INTO tabla
                if (preg_match("/^INSERT INTO\s+`?$tabla`?/i", $linea)) {
                    $sqlFinal[] = $linea;
                    $resultado['insert_copiados'][$tabla] =
                        ($resultado['insert_copiados'][$tabla] ?? 0) + 1;
                    break;
                }
            }
        }

        $sqlFinal[] = "SET FOREIGN_KEY_CHECKS = 1;";

        if (empty($sqlFinal)) {
            $resultado['errores'][] = 'No se encontraron INSERT válidos.';
        } else {
            file_put_contents($archivoDestino, implode(PHP_EOL, $sqlFinal));

            $_SESSION['import']['archivo_procesado'] = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Actualización – Paso 2</title>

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
            <span class="badge bg-primary">Paso 2</span>
            <span class="badge bg-secondary">Paso 3</span>
        </div>

        <div class="card p-4 shadow-sm">

            <h5 class="mb-3">Paso 2 – Procesar datos</h5>

            <p>
                Se generará un archivo SQL limpio con los datos necesarios para el sistema.
                No se modificarán tablas internas.
            </p>

            <form method="POST">
                <button type="submit" class="btn btn-primary">
                    Procesar archivo
                </button>
            </form>

            <?php if (!empty($resultado['errores'])): ?>
                <div class="alert alert-danger mt-3">
                    <?php foreach ($resultado['errores'] as $e): ?>
                        <div><?= htmlspecialchars($e) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($resultado['insert_copiados'])): ?>
                <div class="alert alert-success mt-3">
                    <strong>Procesamiento correcto</strong><br>
                    <?php foreach ($resultado['insert_copiados'] as $tabla => $cant): ?>
                        <?= htmlspecialchars($tabla) ?>: <?= $cant ?> registros<br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>

        <?php if ($_SESSION['import']['archivo_procesado']): ?>
            <div class="text-end mt-3">
                <a href="paso3_importar.php" class="btn btn-success">
                    Continuar al Paso 3 →
                </a>
            </div>
        <?php endif; ?>

    </div>

</body>

</html>