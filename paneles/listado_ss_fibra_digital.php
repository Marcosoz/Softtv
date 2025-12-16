<?php
session_start();
require_once "../config/conexion.php";
require_once "../clases/ss_fibra_digital.php";

// ---------- FILTROS ----------
$paquete_filtro = isset($_GET['paquete_sfd']) && $_GET['paquete_sfd'] !== ''
    ? intval($_GET['paquete_sfd'])
    : null;

$id_abonado = isset($_GET['id_abonado']) && $_GET['id_abonado'] !== ''
    ? intval($_GET['id_abonado'])
    : null;

$fecha_desde = isset($_GET['fecha_desde']) && $_GET['fecha_desde'] !== ''
    ? $_GET['fecha_desde']
    : null;

$fecha_hasta = isset($_GET['fecha_hasta']) && $_GET['fecha_hasta'] !== ''
    ? $_GET['fecha_hasta']
    : null;

$fibra_filtro = isset($_GET['fibra']) && $_GET['fibra'] !== ''
    ? trim($_GET['fibra'])
    : null;

// ---------- RECUPERAR DATOS ----------
$lista = SsFibraDigital::obtenerTodos();

// Filtrar por paquete
if ($paquete_filtro !== null) {
    $lista = array_filter($lista, function ($item) use ($paquete_filtro) {
        return (int)$item->getPaqueteSfd() === $paquete_filtro;
    });
}

// Filtrar por ID de abonado
if ($id_abonado !== null) {
    $lista = array_filter($lista, function ($item) use ($id_abonado) {
        return (int)$item->getIdAbSfd() === $id_abonado;
    });
}

// Filtrar por fecha de solicitud
if ($fecha_desde !== null) {
    $lista = array_filter($lista, function ($item) use ($fecha_desde) {
        return $item->getFechaSolSfd() >= $fecha_desde;
    });
}

if ($fecha_hasta !== null) {
    $lista = array_filter($lista, function ($item) use ($fecha_hasta) {
        return $item->getFechaSolSfd() <= $fecha_hasta;
    });
}

// Filtrar por número de fibra
if ($fibra_filtro !== null) {
    $lista = array_filter($lista, function ($item) use ($fibra_filtro) {
        return stripos($item->getFibraSfd(), $fibra_filtro) !== false;
    });
}

$lista = array_values($lista);

$conteo_paquetes = [];

foreach ($lista as $item) {
    $paq = $item->getPaqueteSfd();

    if (!isset($conteo_paquetes[$paq])) {
        $conteo_paquetes[$paq] = 0;
    }

    $conteo_paquetes[$paq]++;
}

// ---------- PAGINACIÓN ----------
$por_pagina = 20;
$pagina_actual = isset($_GET["page"]) ? max(1, intval($_GET["page"])) : 1;

$total_registros = count($lista);
$total_paginas = max(1, ceil($total_registros / $por_pagina));

if ($pagina_actual > $total_paginas) {
    $pagina_actual = $total_paginas;
}

$inicio = ($pagina_actual - 1) * $por_pagina;
$lista_pagina = array_slice($lista, $inicio, $por_pagina);

// Conservar filtros
function buildUrl($page, $paquete_filtro, $id_abonado, $fecha_desde, $fecha_hasta, $fibra_filtro = null)
{
    $params = [];

    if ($paquete_filtro !== null) $params['paquete_sfd'] = $paquete_filtro;
    if ($id_abonado !== null)     $params['id_abonado'] = $id_abonado;
    if ($fecha_desde !== null)    $params['fecha_desde'] = $fecha_desde;
    if ($fecha_hasta !== null)    $params['fecha_hasta'] = $fecha_hasta;
    if ($fibra_filtro !== null)   $params['fibra'] = $fibra_filtro;

    $params['page'] = $page;

    return '?' . http_build_query($params);
}

$paquetes = [
    2   => 'Paquete pueblos',
    100 => 'Paquete',
    101 => 'Fibo Home',
    102 => 'Fibo Infinit',
    103 => 'Fibo Full',
    104 => 'Fibo Full Comp',
    105 => 'Fibo CATV',
    106 => 'Repetidor 100 20',
    107 => 'Repetidor 200/40',
    108 => 'Repetidor 300/300',
    109 => 'Fibo Infinit CATV',
];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado SS Fibra Digital</title>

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

    <div class="container mt-5">

        <h2 class="mb-4 text-center">Listado: Tipos de paquetes digitales</h2>

        <a href="../layout.php" class="btn btn-secondary mb-3">
            Volver al inicio
        </a>

        <!-- ========= FILTROS ========= -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Paquete</label>
                    <select name="paquete_sfd" class="form-select">
                        <option value="">-- Todos --</option>
                        <?php foreach ($paquetes as $id => $nombre): ?>
                            <option value="<?= $id ?>" <?= ($paquete_filtro == $id ? 'selected' : '') ?>>
                                <?= htmlspecialchars($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Número de abonado</label>
                    <input type="number"
                        name="id_abonado"
                        class="form-control"
                        value="<?= htmlspecialchars($id_abonado) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Número de fibra</label>
                    <input type="text"
                        name="fibra"
                        class="form-control"
                        placeholder="Ej: ZTEGD72..."
                        value="<?= htmlspecialchars($fibra_filtro) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Fecha desde</label>
                    <input type="date"
                        name="fecha_desde"
                        class="form-control"
                        value="<?= htmlspecialchars($fecha_desde) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Fecha hasta</label>
                    <input type="date"
                        name="fecha_hasta"
                        class="form-control"
                        value="<?= htmlspecialchars($fecha_hasta) ?>">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        Filtrar
                    </button>
                </div>

            </form>
        </div>

        <!-- ========= RESUMEN POR PAQUETE ========= -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h6 class="mb-3">Resumen por paquete</h6>
                <div class="row">

                    <?php foreach ($paquetes as $id => $nombre): ?>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <?= htmlspecialchars($nombre) ?>:
                            <strong><?= $conteo_paquetes[$id] ?? 0 ?></strong>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

        <!-- ========= TABLA ========= -->
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">Resultados (<?= $total_registros ?> registros encontrados)</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr class="text-center">
                            <th>Número de abonado</th>
                            <th>Número de fibra</th>
                            <th>Paquete instalado</th>
                            <th>Fecha solicitud servicio</th>
                            <th>Estado del servicio</th>
                            <th>Fecha estado del servicio</th>
                            <th>Fecha inicio del servicio</th>
                            <th>Fecha fin del servicio</th>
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
                                    <td><?= $item->getIdAbSfd() ?></td>
                                    <td><?= htmlspecialchars($item->getFibraSfd()) ?></td>
                                    <td>
                                        <?= $paquetes[$item->getPaqueteSfd()]
                                            ?? 'Desconocido (' . htmlspecialchars($item->getPaqueteSfd()) . ')' ?>
                                    </td>
                                    <td><?= htmlspecialchars($item->getFechaSolSfd()) ?></td>
                                    <td><?= htmlspecialchars($item->getEstadoSfd()) ?></td>
                                    <td><?= htmlspecialchars($item->getFechaEstSfd()) ?></td>
                                    <td><?= htmlspecialchars($item->getFechaInicioServicioSfd()) ?></td>
                                    <td><?= htmlspecialchars($item->getFechaFinServicioSfd()) ?></td>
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

                    <li class="page-item <?= $pagina_actual <= 1 ? "disabled" : "" ?>">
                        <a class="page-link" href="<?= buildUrl($pagina_actual - 1, $paquete_filtro, $id_abonado, $fecha_desde, $fecha_hasta, $fibra_filtro) ?>">Anterior</a>
                    </li>

                    <li class="page-item <?= $pagina_actual == 1 ? "active" : "" ?>">
                        <a class="page-link" href="<?= buildUrl(1, $paquete_filtro, $id_abonado, $fecha_desde, $fecha_hasta, $fibra_filtro) ?>">1</a>
                    </li>

                    <?php if ($pagina_actual > 4): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>

                    <?php
                    $start = max(2, $pagina_actual - 2);
                    $end   = min($total_paginas - 1, $pagina_actual + 2);
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= $i == $pagina_actual ? "active" : "" ?>">
                            <a class="page-link" href="<?= buildUrl($i, $paquete_filtro, $id_abonado, $fecha_desde, $fecha_hasta, $fibra_filtro) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($pagina_actual < $total_paginas - 3): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>

                    <li class="page-item <?= $pagina_actual == $total_paginas ? "active" : "" ?>">
                        <a class="page-link" href="<?= buildUrl($total_paginas, $paquete_filtro, $id_abonado, $fecha_desde, $fecha_hasta, $fibra_filtro) ?>">
                            <?= $total_paginas ?>
                        </a>
                    </li>

                    <li class="page-item <?= $pagina_actual >= $total_paginas ? "disabled" : "" ?>">
                        <a class="page-link" href="<?= buildUrl($pagina_actual + 1, $paquete_filtro, $id_abonado, $fecha_desde, $fecha_hasta, $fibra_filtro) ?>">Siguiente</a>
                    </li>

                </ul>
            </nav>
        <?php endif; ?>

    </div>

</body>

</html>