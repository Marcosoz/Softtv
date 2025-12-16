<?php
session_start();
require_once "../config/conexion.php";
require_once "../clases/estado_ab.php";

// Valores recibidos del formulario (GET)
$desde     = isset($_GET["desde"]) && $_GET["desde"] !== '' ? $_GET["desde"] : null;
$hasta     = isset($_GET["hasta"]) && $_GET["hasta"] !== '' ? $_GET["hasta"] : null;
$id_ab_ea  = isset($_GET['id_ab_ea']) && $_GET['id_ab_ea'] !== '' ? $_GET['id_ab_ea'] : null;
$estado_ea = isset($_GET["estado_ea"]) && $_GET["estado_ea"] !== '' ? $_GET["estado_ea"] : null;
$ultimo    = isset($_GET['ultimo']) && ($_GET['ultimo'] == '1' || strtolower($_GET['ultimo']) === 'on');

// Llamar al método adecuado
if ($ultimo) {
    // Recupera sólo el último estado por cliente (aplica rango y filtros internamente)
    $estados = EstadoAB::recuperarUltimosEstados($desde, $hasta, $id_ab_ea, $estado_ea);
} else {
    // Recupera el histórico según filtros
    $estados = EstadoAB::recuperarPorRangoFechas($desde, $hasta, $id_ab_ea, $estado_ea);
}

// Inicializar conteo por estado (asegurar claves)
$conteo = [
    "Conectado" => 0,
    "Desconectado" => 0,
    "Pendiente de Conexión" => 0,
    "Pendiente de desconexión" => 0
];

// Contar según los resultados obtenidos
if (!empty($estados) && is_array($estados)) {
    foreach ($estados as $fila) {
        // Aseguramos que exista la clave estado_ea en la fila
        $estado = isset($fila['estado_ea']) ? $fila['estado_ea'] : null;
        if ($estado !== null && isset($conteo[$estado])) {
            $conteo[$estado]++;
        }
    }
}

// Ahora $estados tiene las filas a mostrar y $conteo los totales por estado
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estados AB</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .card {
            border-radius: 10px;
        }

        .table th {
            background: #0d6efd;
            color: white;
        }

        .filter-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container mt-5">

        <!-- Título -->
        <h2 class="mb-4 text-center">Estado de clientes</h2>

        <a href="../layout.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>


        <!-- FILTROS -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="GET" class="row g-3 mb-4">

                <div class="col-md-3">
                    <label class="form-label">Desde:</label>
                    <input type="date" name="desde" class="form-control" value="<?= $desde; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Hasta:</label>
                    <input type="date" name="hasta" class="form-control" value="<?= $hasta; ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Numero de abonado:</label>
                    <input type="number" name="id_ab_ea" class="form-control"
                        value="<?= isset($_GET['id_ab_ea']) ? $_GET['id_ab_ea'] : ''; ?>"
                        placeholder="Ej: 1213">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Estado:</label>
                    <select name="estado_ea" class="form-select">
                        <option value="">-- Todos --</option>
                        <option value="Conectado" <?= ($estado_ea == "Conectado") ? "selected" : "" ?>>Conectado</option>
                        <option value="Desconectado" <?= ($estado_ea == "Desconectado") ? "selected" : "" ?>>Desconectado</option>
                        <option value="Pendiente de Conexión" <?= ($estado_ea == "Pendiente de Conexión") ? "selected" : "" ?>>Pendiente de Conexión</option>
                        <option value="Pendiente de desconexión" <?= ($estado_ea == "Pendiente de desconexión") ? "selected" : "" ?>>Pendiente de desconexión</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ultimo" id="ultimo" value="1" <?= $ultimo ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ultimo">
                            Solo último estado por cliente
                        </label>
                    </div>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
            </form>

        </div>

        <!-- TABLA DE RESUMEN -->
        <div class="card mb-4">
            <div class="card-body">
                <h6>Resumen por estado</h6>
                <div class="row">
                    <div class="col-sm-3">Conectado: <strong><?= $conteo['Conectado'] ?></strong></div>
                    <div class="col-sm-3">Desconectado: <strong><?= $conteo['Desconectado'] ?></strong></div>
                    <div class="col-sm-3">Pendiente de Conexión: <strong><?= $conteo['Pendiente de Conexión'] ?></strong></div>
                    <div class="col-sm-3">Pendiente de desconexión: <strong><?= $conteo['Pendiente de desconexión'] ?></strong></div>
                </div>
            </div>
        </div>

        <!-- TABLA PRINCIPAL -->
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">Resultados</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr class="text-center">
                            <th>Numero de abonado</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($estados)): ?>
                            <?php foreach ($estados as $fila): ?>
                                <tr class="text-center">
                                    <td><?= $fila["id_ab_ea"] ?></td>
                                    <td><?= $fila["fecha_ea"] ?></td>
                                    <td><?= $fila["estado_ea"] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Sin resultados para este rango de fechas.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>