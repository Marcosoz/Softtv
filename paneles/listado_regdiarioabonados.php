<?php
session_start();
require_once "../config/conexion.php";
require_once "../clases/regdiarioabonados.php";

// Capturar fechas del filtro
$desde = $_GET['desde'] ?? null;
$hasta = $_GET['hasta'] ?? null;

// Obtener los valores filtrados o todos
$registros = RegDiarioAbonados::recuperarPorRangoFechas($desde, $hasta);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro Diario de Abonados</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <div class="container py-4">
        <h2 class="mb-4 fw-bold">Registros diarios de abonados</h2>

        <a href="../layout.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>

        <!-- Filtro -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Desde</label>
                        <input type="date" name="desde" class="form-control"
                            value="<?= htmlspecialchars($desde ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Hasta</label>
                        <input type="date" name="hasta" class="form-control"
                            value="<?= htmlspecialchars($hasta ?? '') ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-primary w-100" type="submit">Buscar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Estado</th>
                            <th>Cantidad</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($registros)) : ?>
                            <?php foreach ($registros as $r) : ?>
                                <tr>
                                    <td><?= htmlspecialchars($r->getIdRda()) ?></td>
                                    <td><?= htmlspecialchars($r->getEstadoRda()) ?></td>
                                    <td><?= htmlspecialchars($r->getCantidadRda()) ?></td>
                                    <td><?= htmlspecialchars($r->getFechaRda()->format("Y-m-d")) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    No se encontraron registros
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>

</html>