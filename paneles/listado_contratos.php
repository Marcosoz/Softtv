<?php
session_start();
require_once "../config/conexion.php";
require_once "../clases/Contrato.php";

// ---------- FILTROS ----------
$tipo_contrato_filtro = isset($_GET['id_pe_ct']) && $_GET['id_pe_ct'] !== ''
    ? intval($_GET['id_pe_ct'])
    : null;

$nombre_filtro = isset($_GET['nom_ct']) && trim($_GET['nom_ct']) !== ''
    ? trim($_GET['nom_ct'])
    : null;

$id_abonado = isset($_GET['id_ab_ct']) && $_GET['id_ab_ct'] !== ''
    ? intval($_GET['id_ab_ct'])
    : null;

$direccion = isset($_GET['direccion'])
    ? trim($_GET['direccion'])
    : '';

// ---------- RECUPERAR DATOS ----------
$lista = Contrato::obtenerTodos();

// Filtrar por ID
if ($id_abonado !== null) {
    $lista = array_filter($lista, function ($item) use ($id_abonado) {
        return (int)$item->getIdAbCt() === $id_abonado;
    });
}

// Filtrar por nombre (LIKE)
if ($nombre_filtro !== null) {
    $lista = array_filter($lista, function ($item) use ($nombre_filtro) {
        return stripos($item->getNomCt(), $nombre_filtro) !== false;
    });
}

// Filtrar por tipo de contrato
if ($tipo_contrato_filtro !== null) {
    $lista = array_filter($lista, function ($item) use ($tipo_contrato_filtro) {
        return (int)$item->getIdPeCt() === $tipo_contrato_filtro;
    });
}

// Filtrar por Dirección
if ($direccion !== '') {
    $lista = array_filter($lista, function ($item) use ($direccion) {
        return stripos($item->getDirCt(), $direccion) !== false;
    });
}

$lista = array_values($lista);

$conteo_tipos = [];

foreach ($lista as $item) {
    $tipo = $item->getIdPeCt();

    if (!isset($conteo_tipos[$tipo])) {
        $conteo_tipos[$tipo] = 0;
    }

    $conteo_tipos[$tipo]++;
}

// ---------- PAGINACIÓN ----------
$por_pagina = 20;
$pagina_actual = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

$total_registros = count($lista);
$total_paginas = max(1, ceil($total_registros / $por_pagina));

if ($pagina_actual > $total_paginas) {
    $pagina_actual = $total_paginas;
}

$inicio = ($pagina_actual - 1) * $por_pagina;
$lista_pagina = array_slice($lista, $inicio, $por_pagina);

// ---------- URL CON FILTROS ----------
function buildUrl($page, $tipo_contrato_filtro, $nombre_filtro, $id_abonado, $direccion)
{
    $params = [];

    if ($tipo_contrato_filtro !== null) {
        $params['id_pe_ct'] = $tipo_contrato_filtro;
    }

    if ($nombre_filtro !== null && $nombre_filtro !== '') {
        $params['nom_ct'] = $nombre_filtro;
    }

    if ($id_abonado !== null) {
        $params['id_ab_ct'] = $id_abonado;
    }

    if ($direccion !== '') {
        $params['direccion'] = $direccion;
    }

    $params['page'] = $page;

    return '?' . http_build_query($params);
}

$tipos_contrato = [
    12 => 'Abono Premium',
    13 => 'Abono Comun PL',
    14 => 'Abono Pueblos',
    15 => 'Bonificado'
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Contratos</title>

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

        <h2 class="mb-4 text-center">Listado de Clientes por contratos de TV Cable</h2>

        <a href="../layout.php" class="btn btn-secondary mb-3">
            Volver al inicio
        </a>

        <!-- ========= FILTROS ========= -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Tipo de contrato</label>
                    <select name="id_pe_ct" class="form-select">
                        <option value="">-- Todos --</option>
                        <?php foreach ($tipos_contrato as $id => $nombre): ?>
                            <option value="<?= $id ?>" <?= ($tipo_contrato_filtro == $id ? 'selected' : '') ?>>
                                <?= htmlspecialchars($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Número de abonado</label>
                    <input type="number"
                        name="id_ab_ct"
                        class="form-control"
                        value="<?= htmlspecialchars($id_abonado) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nombre</label>
                    <input
                        type="text"
                        name="nom_ct"
                        class="form-control"
                        value="<?= htmlspecialchars($nombre_filtro ?? '') ?>"
                        placeholder="Buscar por nombre">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Dirección</label>
                    <input type="text"
                        name="direccion"
                        class="form-control"
                        value="<?= htmlspecialchars($direccion ?? '') ?>">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        Filtrar
                    </button>
                </div>

            </form>
        </div>

        <!-- ========= RESUMEN POR TIPO DE CONTRATO ========= -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h6 class="mb-3">Resumen por tipo de contrato</h6>
                <div class="row">

                    <?php foreach ($tipos_contrato as $id => $nombre): ?>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <?= htmlspecialchars($nombre) ?>:
                            <strong><?= $conteo_tipos[$id] ?? 0 ?></strong>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

        <!-- ========= TABLA ========= -->
        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">
                Resultados (<?= $total_registros ?> registros encontrados)
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead>
                        <tr class="text-center">
                            <th>Número de abonado</th>
                            <th>Tipo de Contrato</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($lista_pagina)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    No existen registros para este filtro.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($lista_pagina as $item): ?>
                                <tr class="text-center">
                                    <td><?= $item->getIdAbCt() ?></td>
                                    <td>
                                        <?= $tipos_contrato[$item->getIdPeCt()]
                                            ?? 'Desconocido (' . htmlspecialchars($item->getIdPeCt()) . ')' ?>
                                    </td>
                                    <td><?= htmlspecialchars($item->getNomCt()) ?></td>
                                    <td><?= htmlspecialchars($item->getDirCt()) ?></td>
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

                    <li class="page-item <?= $pagina_actual <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link"
                            href="<?= buildUrl($pagina_actual - 1, $tipo_contrato_filtro, $nombre_filtro, $id_abonado, $direccion) ?>">
                            Anterior
                        </a>
                    </li>

                    <li class="page-item <?= $pagina_actual == 1 ? 'active' : '' ?>">
                        <a class="page-link" href="<?= buildUrl(1, $tipo_contrato_filtro, $nombre_filtro, $id_abonado, $direccion) ?>">1</a>
                    </li>

                    <?php if ($pagina_actual > 4): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>

                    <?php
                    $start = max(2, $pagina_actual - 2);
                    $end   = min($total_paginas - 1, $pagina_actual + 2);
                    for ($i = $start; $i <= $end; $i++):
                    ?>
                        <li class="page-item <?= $i == $pagina_actual ? 'active' : '' ?>">
                            <a class="page-link"
                                href="<?= buildUrl($i, $tipo_contrato_filtro, $nombre_filtro, $id_abonado, $direccion) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($pagina_actual < $total_paginas - 3): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>

                    <li class="page-item <?= $pagina_actual == $total_paginas ? 'active' : '' ?>">
                        <a class="page-link"
                            href="<?= buildUrl($total_paginas, $tipo_contrato_filtro, $nombre_filtro, $id_abonado, $direccion) ?>">
                            <?= $total_paginas ?>
                        </a>
                    </li>

                    <li class="page-item <?= $pagina_actual >= $total_paginas ? 'disabled' : '' ?>">
                        <a class="page-link"
                            href="<?= buildUrl($pagina_actual + 1, $tipo_contrato_filtro, $nombre_filtro, $id_abonado, $direccion) ?>">
                            Siguiente
                        </a>
                    </li>

                </ul>
            </nav>
        <?php endif; ?>

    </div>

</body>

</html>