<?php
session_start();
require_once "../config/conexion.php";
require_once '../clases/fibra_abonado.php';

// ===== FILTRO POR ID =====
$id_filtro = isset($_GET['id_ab_fib']) && $_GET['id_ab_fib'] !== ''
    ? intval($_GET['id_ab_fib'])
    : null;

// ===== FILTRO POR CODIGO =====
$codigo_filtro = isset($_GET['nro_fibra_fib']) && $_GET['nro_fibra_fib'] !== ''
    ? trim($_GET['nro_fibra_fib'])
    : null;


// Recuperar todos los registros
$lista = FibraAbonado::obtenerTodos();

// Aplicar filtro por ID
if ($id_filtro !== null) {
    $lista = array_filter($lista, function ($fibra) use ($id_filtro) {
        return (int)$fibra->getIdAbFib() === $id_filtro;
    });

    // Reindexar array
    $lista = array_values($lista);
}

// Aplicar filtro por CODIGO FIBRA
if ($codigo_filtro !== null) {
    $lista = array_filter($lista, function ($fibra) use ($codigo_filtro) {
        return stripos($fibra->getNroFibraFib(), $codigo_filtro) !== false;
    });

    $lista = array_values($lista);
}


    // Reindexar array
    $lista = array_values($lista);

// Crear array de conteos
$conteoFabricantes = [];

// Recorrer lista y contar primeras 3 letras
foreach ($lista as $fibra) {
    $fab = strtoupper(substr($fibra->getNroFibraFib(), 0, 3)); // ejemplo: ZTE

    if (!isset($conteoFabricantes[$fab])) {
        $conteoFabricantes[$fab] = 0;
    }

    $conteoFabricantes[$fab]++;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Listado: Tipo de Fibra del Abonado</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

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
    </style>
</head>

<body>

    <div class="container mt-5">

        <h2 class="mb-4 text-center">Listado: Tipo de Fibra del Abonado</h2>

        <a href="../layout.php" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left-circle"></i> Volver al inicio
        </a>

        <!-- ========= FILTRO ========= -->
        <div class="card p-4 mb-4 shadow-sm">
            <form method="GET" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Filtrar por numero de Abonado</label>
                    <input type="number"
                        name="id_ab_fib"
                        class="form-control"
                        placeholder="Ingrese ID"
                        value="<?= htmlspecialchars($id_filtro ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Filtrar por código de fibra</label>
                    <input type="text"
                        name="nro_fibra_fib"
                        class="form-control"
                        placeholder="Ingrese Codigo"
                        value="<?= htmlspecialchars($codigo_filtro ?? '') ?>">
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        Filtrar
                    </button>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <a href="listado_fibra.php" class="btn btn-outline-secondary w-100">
                        Limpiar
                    </a>
                </div>

            </form>
        </div>


        <!-- TABLA DE RESUMEN POR FABRICANTE -->
        <div class="card mb-4">
            <div class="card-body">
                <h6>Resumen por fabricante</h6>
                <div class="row">

                    <?php foreach ($conteoFabricantes as $fab => $cantidad): ?>
                        <div class="col-sm-3">
                            <?= htmlspecialchars($fab) ?>:
                            <strong><?= $cantidad ?></strong>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>

        <div class="card p-4 shadow-sm">
            <h5 class="mb-3">Resultados</h5>

            <?php if (empty($lista)) : ?>
                <div class="alert alert-info text-center">
                    No se encontraron registros.
                </div>
            <?php else : ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-center">
                                <th>Número de abonado</th>
                                <th>Número de contrato</th>
                                <th>Operador</th>
                                <th>Fecha que recibe el cliente</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($lista as $fibra) : ?>
                                <tr class="text-center">
                                    <td><?= $fibra->getIdAbFib(); ?></td>
                                    <td><?= htmlspecialchars($fibra->getNroFibraFib()); ?></td>
                                    <td><?= htmlspecialchars($fibra->getOpTar()); ?></td>
                                    <td><?= $fibra->getFechaRecibeCliente()->format('Y-m-d'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php endif; ?>

        </div>

    </div>

</body>

</html>