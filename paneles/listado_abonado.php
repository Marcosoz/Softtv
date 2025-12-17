<?php
session_start();
require_once "../config/conexion.php";
require_once "../clases/abonado.php";

// ---------- FILTROS ----------
$numero_ab = isset($_GET['numero_ab']) && $_GET['numero_ab'] !== '' ? intval($_GET['numero_ab']) : null;
$nombre_ab = isset($_GET['nombre_ab']) && $_GET['nombre_ab'] !== '' ? trim($_GET['nombre_ab']) : null;
$refDom_ab = isset($_GET['refDom_ab']) && $_GET['refDom_ab'] !== '' ? trim($_GET['refDom_ab']) : null;
$numDoc_ab = isset($_GET['numDoc_ab']) && $_GET['numDoc_ab'] !== '' ? trim($_GET['numDoc_ab']) : null;
$estado_ab = isset($_GET['estado_ab']) && $_GET['estado_ab'] !== '' ? trim($_GET['estado_ab']) : null;
$localidad_ab = isset($_GET['localidad_ab']) && $_GET['localidad_ab'] !== ''
    ? intval($_GET['localidad_ab'])
    : null;

$filtros = compact('numero_ab', 'nombre_ab', 'refDom_ab', 'numDoc_ab', 'estado_ab', 'localidad_ab');

// ---------- DATOS ----------
$lista = Abonado::listar($filtros);
// Convertir arrays en objetos Abonado
$lista = array_map(function ($row) {
    return new Abonado(
        $row['numero_ab'],
        $row['nombre_ab'],
        $row['apellido_ab'],
        $row['refDom_ab'],
        $row['localidad_ab'],
        $row['telefono_ab'],
        $row['celular_ab'],
        $row['numDoc_ab'],
        $row['estado_ab']
    );
}, $lista);

$contadorLocalidades = [];

$contadorEstados = Abonado::contadorPorEstado();

// ---------- PAGINACIÓN ----------
$por_pagina = 20;
$pagina_actual = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$total_registros = count($lista);
$total_paginas = max(1, ceil($total_registros / $por_pagina));
if ($pagina_actual > $total_paginas) $pagina_actual = $total_paginas;
$inicio = ($pagina_actual - 1) * $por_pagina;
$lista_pagina = array_slice($lista, $inicio, $por_pagina);

function buildUrl($page, $filtros)
{
    $params = array_filter($filtros, fn($v) => $v !== null && $v !== '');
    $params['page'] = $page;
    return '?' . http_build_query($params);
}

$localidades = [
    1 => 'Florida',
    2 => 'Mendoza Grande',
    3 => 'Mendoza Chico'
];

// Inicializamos en cero
foreach ($localidades as $id => $nombre) {
    $contadorLocalidades[$id] = 0;
}

// Contamos según los abonados filtrados
foreach ($lista as $a) {
    $loc = $a->getLocalidadAb();
    if (isset($contadorLocalidades[$loc])) {
        $contadorLocalidades[$loc]++;
    }
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado de Abonados</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }

        .table th {
            background: #0d6efd;
            color: #fff;
        }

        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">

        <h2 class="mb-4 text-center">Listado de Abonados</h2>
        <a href="../layout.php" class="btn btn-secondary mb-3">Volver al inicio</a>

        <!-- FILTROS -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="GET" class="row g-3">
                <div class="col-md-2"><label class="form-label">Número</label><input type="number" name="numero_ab" class="form-control" value="<?= htmlspecialchars($numero_ab) ?>"></div>
                <div class="col-md-3"><label class="form-label">Nombre</label><input type="text" name="nombre_ab" class="form-control" value="<?= htmlspecialchars($nombre_ab) ?>"></div>
                <div class="col-md-3"><label class="form-label">Dirección</label><input type="text" name="refDom_ab" class="form-control" value="<?= htmlspecialchars($refDom_ab) ?>"></div>
                <div class="col-md-2"><label class="form-label">Documento</label><input type="text" name="numDoc_ab" class="form-control" value="<?= htmlspecialchars($numDoc_ab) ?>"></div>
                
                <div class="col-md-3">
                    <label class="form-label">Estado:</label>
                    <select name="estado_ab" class="form-select">
                        <option value="">-- Todos --</option>
                        <option value="Conectado" <?= ($estado_ab == "Conectado") ? "selected" : "" ?>>Conectado</option>
                        <option value="Desconectado" <?= ($estado_ab == "Desconectado") ? "selected" : "" ?>>Desconectado</option>
                        <option value="Pendiente de Conexión" <?= ($estado_ab == "Pendiente de Conexión") ? "selected" : "" ?>>Pendiente de Conexión</option>
                        <option value="Pendiente de desconexión" <?= ($estado_ab == "Pendiente de desconexión") ? "selected" : "" ?>>Pendiente de desconexión</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Localidad:</label>
                    <select name="localidad_ab" class="form-select">
                        <option value="">-- Todas --</option>
                        <?php foreach ($localidades as $id => $nombre): ?>
                            <option value="<?= $id ?>" <?= ($localidad_ab == $id) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($nombre) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-12"><button class="btn btn-primary w-100">Filtrar</button></div>
            </form>
        </div>

        <!-- RESUMEN POR ESTADO -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h6 class="mb-3">Resumen por estado</h6>
                <div class="row">
                    <?php foreach ($contadorEstados as $estado => $total): ?>
                        <div class="col-md-3 col-sm-6 mb-2">
                            <?= htmlspecialchars($estado) ?>: <strong><?= $total ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- RESUMEN POR LOCALIDAD -->
            <div class="card mb-4 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Resumen por localidad</h6>
                    <div class="row">
                        <?php foreach ($contadorLocalidades as $id => $total): ?>
                            <div class="col-md-3 col-sm-6 mb-2">
                                <?= htmlspecialchars($localidades[$id]) ?>:
                                <strong><?= $total ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- TABLA -->
            <div class="card p-4 shadow-sm">
                <h5 class="mb-3">Resultados (<?= $total_registros ?> registros)</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">

                        <thead>
                            <tr class="text-center">
                                <th>Número de abonado</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Dirección</th>
                                <th>Localidad</th>
                                <th>Teléfono</th>
                                <th>Celular</th>
                                <th>Documento</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lista_pagina)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Sin resultados</td>
                                </tr>
                                <?php else: foreach ($lista_pagina as $a): ?>
                                    <tr class="text-center">
                                        <td><?= $a->getNumeroAb() ?></td>
                                        <td><?= htmlspecialchars($a->getNombreAb()) ?></td>
                                        <td><?= htmlspecialchars($a->getApellidoAb()) ?></td>
                                        <td><?= htmlspecialchars($a->getRefDomAb()) ?></td>
                                        <td>
                                            <?= htmlspecialchars(
                                                $localidades[$a->getLocalidadAb()]
                                                    ?? 'Desconocida (' . $a->getLocalidadAb() . ')'
                                            ) ?>
                                        </td>
                                        <td><?= htmlspecialchars($a->getTelefonoAb()) ?></td>
                                        <td><?= htmlspecialchars($a->getCelularAb()) ?></td>
                                        <td><?= htmlspecialchars($a->getNumDocAb()) ?></td>
                                        <td><?= htmlspecialchars($a->getEstadoAb()) ?></td>
                                    </tr>
                            <?php endforeach;
                            endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- PAGINACIÓN -->
            <?php if ($total_paginas > 1): ?>
                <nav class="mt-3">
                    <ul class="pagination justify-content-center">

                        <!-- Anterior -->
                        <li class="page-item <?= $pagina_actual <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= buildUrl($pagina_actual - 1, $filtros) ?>">
                                Anterior
                            </a>
                        </li>

                        <!-- Página 1 -->
                        <li class="page-item <?= $pagina_actual == 1 ? 'active' : '' ?>">
                            <a class="page-link" href="<?= buildUrl(1, $filtros) ?>">1</a>
                        </li>

                        <!-- Puntos suspensivos iniciales -->
                        <?php if ($pagina_actual > 4): ?>
                            <li class="page-item disabled"><span class="page-link">…</span></li>
                        <?php endif; ?>

                        <!-- Páginas intermedias -->
                        <?php
                        $inicio = max(2, $pagina_actual - 2);
                        $fin    = min($total_paginas - 1, $pagina_actual + 2);

                        for ($i = $inicio; $i <= $fin; $i++):
                        ?>
                            <li class="page-item <?= $i == $pagina_actual ? 'active' : '' ?>">
                                <a class="page-link" href="<?= buildUrl($i, $filtros) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <!-- Puntos suspensivos finales -->
                        <?php if ($pagina_actual < $total_paginas - 3): ?>
                            <li class="page-item disabled"><span class="page-link">…</span></li>
                        <?php endif; ?>

                        <!-- Última página -->
                        <?php if ($total_paginas > 1): ?>
                            <li class="page-item <?= $pagina_actual == $total_paginas ? 'active' : '' ?>">
                                <a class="page-link" href="<?= buildUrl($total_paginas, $filtros) ?>">
                                    <?= $total_paginas ?>
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Siguiente -->
                        <li class="page-item <?= $pagina_actual >= $total_paginas ? 'disabled' : '' ?>">
                            <a class="page-link" href="<?= buildUrl($pagina_actual + 1, $filtros) ?>">
                                Siguiente
                            </a>
                        </li>

                    </ul>
                </nav>
            <?php endif; ?>

        </div>
</body>

</html>