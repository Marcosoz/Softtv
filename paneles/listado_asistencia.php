<?php
session_start();
require_once "../config/conexion.php";
require_once "../clases/asistencia_abonado.php";

// ---------- FILTROS ----------
$desde = isset($_GET["desde"]) && $_GET["desde"] !== "" ? $_GET["desde"] : null;
$hasta = isset($_GET["hasta"]) && $_GET["hasta"] !== "" ? $_GET["hasta"] : null;


// ---------- RECUPERAR DATOS ----------
$lista = AsistenciaAbonado::obtenerTodos();

// Filtrar por fechas
if ($desde || $hasta) {
    $lista = array_filter($lista, function ($item) use ($desde, $hasta) {
        if (!$item->getFechaAa()) return false;

        $fecha = $item->getFechaAa()->format('Y-m-d');

        if ($desde && $fecha < $desde) return false;
        if ($hasta && $fecha > $hasta) return false;

        return true;
    });
}

$tipo_solicitud = isset($_GET["tipo_solicitud"]) && $_GET["tipo_solicitud"] !== ""
    ? intval($_GET["tipo_solicitud"])
    : null;

// Filtrar por tipo de solicitud
if ($tipo_solicitud !== null) {
    $lista = array_filter($lista, function ($item) use ($tipo_solicitud) {
        return $item->getIdSoAa() == $tipo_solicitud;
    });
}

$servicios = [
    1 => "Conectar",
    2 => "Desconexion",
    3 => "Reparacion de señal",
    4 => "Mudanzas",
    5 => "Notas",
    6 => "Desconexion del TAP",
    7 => "Derivado",
    8 => "Cambio de paquete",
    9 => "Problema de canalera",
    10 => "Trasladar la trampa",
    11 => "Reconexion",
    12 => "Autoprogramar",
    13 => "Sin señal",
    14 => "Cambio de titular",
    15 => "Envio carta Clearing",
    16 => "Clearing",
    17 => "Instalar Deco",
    18 => "Desinstalar Deco",
    19 => "Instalar tarjeta digital"
];

$lista = array_values($lista);

// ---------- PAGINACIÓN ----------
$por_pagina = 20;
$pagina_actual = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;

// Total de registros
$total_registros = count($lista);
$total_paginas = max(1, ceil($total_registros / $por_pagina));

if ($pagina_actual > $total_paginas) {
    $pagina_actual = $total_paginas;
}

$inicio = ($pagina_actual - 1) * $por_pagina;
$lista_pagina = array_slice($lista, $inicio, $por_pagina);

// Función para conservar filtros en paginación
function buildUrl($page, $desde, $hasta, $tipo_solicitud)
{
    $params = [];
    if ($desde) $params["desde"] = $desde;
    if ($hasta) $params["hasta"] = $hasta;
    if ($tipo_solicitud) $params["tipo_solicitud"] = $tipo_solicitud;
    $params["page"] = $page;
    return "?" . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Asistencias</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f8f9fa;
        }

        .table th {
            background: #0d6efd;
            color: white;
        }

        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="container mt-4">

        <h2 class="mb-4 text-center">Listado de Asistencias</h2>

        <a href="../layout.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>

        <!-- ========= FILTROS ========= -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Desde:</label>
                    <input type="date" name="desde" class="form-control"
                        value="<?= htmlspecialchars($desde) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Hasta:</label>
                    <input type="date" name="hasta" class="form-control"
                        value="<?= htmlspecialchars($hasta) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tipo de Solicitud:</label>
                    <select name="tipo_solicitud" class="form-select">
                        <option value="">-- Todos --</option>
                        <?php foreach ($servicios as $id => $nombre): ?>
                            <option value="<?= $id ?>" <?= ($tipo_solicitud == $id ? "selected" : "") ?>>
                                <?= htmlspecialchars($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>

            </form>
        </div>

        <!-- ========= TABLA PRINCIPAL ========= -->
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">Resultados (<?= $total_registros ?> registros encontrados)</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr class="text-center">
                            <th>Tipo de Solicitud</th>
                            <th>Número de abonado</th>
                            <th>Descripción completa</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Operador</th>
                            <th>Estado anterior</th>
                            <th>Estado actual</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($lista_pagina)): ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-3">
                                    No existen registros para este filtro.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($lista_pagina as $item): ?>
                                <tr class="text-center">
                                    <td><?= $item->getServicioNombre() ?></td>
                                    <td><?= $item->getIdAbAa() ?></td>
                                    <td><?= htmlspecialchars($item->getDescAa()) ?></td>
                                    <td><?= $item->getFechaAa() ? $item->getFechaAa()->format('Y-m-d') : "" ?></td>
                                    <td><?= htmlspecialchars($item->getEstadoAa()) ?></td>
                                    <td><?= htmlspecialchars($item->getOpAa()) ?></td>
                                    <td><?= htmlspecialchars($item->getEstadoAbAnterior()) ?></td>
                                    <td><?= htmlspecialchars($item->getEstadoAbActual()) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>

        <!-- ========= PAGINACIÓN ========= -->
        <?php if ($total_paginas > 1): ?>
            <nav class="mt-3">
                <ul class="pagination justify-content-center">

                    <!-- Botón anterior -->
                    <li class="page-item <?= $pagina_actual <= 1 ? "disabled" : "" ?>">
                        <a class="page-link" href="<?= buildUrl($pagina_actual - 1, $desde, $hasta, $tipo_solicitud) ?>">Anterior</a>
                    </li>

                    <!-- Página 1 -->
                    <li class="page-item <?= $pagina_actual == 1 ? "active" : "" ?>">
                        <a class="page-link" href="<?= buildUrl(1, $desde, $hasta, $tipo_solicitud) ?>">1</a>
                    </li>

                    <!-- Elipsis -->
                    <?php if ($pagina_actual > 4): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>

                    <!-- Páginas cercanas -->
                    <?php
                    $start = max(2, $pagina_actual - 2);
                    $end   = min($total_paginas - 1, $pagina_actual + 2);
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= $i == $pagina_actual ? "active" : "" ?>">
                            <a class="page-link" href="<?= buildUrl($i, $desde, $hasta, $tipo_solicitud) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <!-- Elipsis antes del final -->
                    <?php if ($pagina_actual < $total_paginas - 3): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>

                    <!-- Última página -->
                    <li class="page-item <?= $pagina_actual == $total_paginas ? "active" : "" ?>">
                        <a class="page-link" href="<?= buildUrl($total_paginas, $desde, $hasta, $tipo_solicitud) ?>">
                            <?= $total_paginas ?>
                        </a>
                    </li>

                    <!-- Botón siguiente -->
                    <li class="page-item <?= $pagina_actual >= $total_paginas ? "disabled" : "" ?>">
                        <a class="page-link" href="<?= buildUrl($pagina_actual + 1, $desde, $hasta, $tipo_solicitud) ?>">Siguiente</a>
                    </li>

                </ul>
            </nav>
        <?php endif; ?>

    </div>

</body>

</html>