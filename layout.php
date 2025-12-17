<?php
session_start();
require_once "config/config.php";
require_once "config/conexion.php";
require_once "usuarios.php";
if (!isset($titulo)) $titulo = "Sistema";

$NombreUsuario = $_SESSION["username"];

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f7;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .dashboard-card {
            transition: .2s ease;
            cursor: pointer;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 6px 18px rgba(0, 0, 0, .1);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="layout.php">Panel Principal</a>

            <div class="d-flex">
                <a href="login/logout.php" class="btn btn-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                </a>
                <a href="paneles/panel_usuario.php" class="btn btn-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Mi cuenta
                </a>
            </div>
        </div>
    </nav>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="container py-5">

        <h3 class="mb-4">
            Hola, <?php echo htmlspecialchars($NombreUsuario); ?>
        </h3>

        <div class="row g-4">

            <!-- Importar archivo -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>../actualizacion/paso1_subir.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-upload"></i> Importar archivo</h5>
                            <p class="card-text text-muted">Cargar datos del sistema.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Listado de clientes y contratos -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/listado_contratos.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-people"></i> Clientes y contratos por TV Cable</h5>
                            <p class="card-text text-muted">Informacion de abonados por contratos de tv cable coaxial.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Estado de clientes -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/estado_ab_panel.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-activity"></i> Estado de clientes</h5>
                            <p class="card-text text-muted">Conectados / Desconectados.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Ordenes -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/agregarUsuarios/form_agregar_usuario.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-card-checklist"></i> Usuarios</h5>
                            <p class="card-text text-muted">Gestión de usuarios del sistema.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Registro diario de abonados -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/listado_regdiarioabonados.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-card-checklist"></i>Registro diario de abonados</h5>
                            <p class="card-text text-muted">Conectados / Desconectados.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Registro Tipos de equipos instalados -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/listado_fibra.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-card-checklist"></i>Registro de equipos instalados</h5>
                            <p class="card-text text-muted">Equipos ZTE / Otros.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Listado de asistencias -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/listado_asistencia.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-card-checklist"></i>Listado de Asistencias</h5>
                            <p class="card-text text-muted">Lista de los trabajos realizados a clientes.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Listado tipo de paquetes digital -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/listado_ss_fibra_digital.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-card-checklist"></i>Listado de Paquetes Digitales</h5>
                            <p class="card-text text-muted">Lista de los clientes con sus correspondientes paquetes digitales.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Listado de abonados -->
            <div class="col-md-6 col-lg-4">
                <a href="<?= BASE_URL ?>/paneles/listado_abonado.php" class="text-decoration-none">
                    <div class="card dashboard-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><i class="bi bi-card-checklist"></i>Listado de abonados</h5>
                            <p class="card-text text-muted">Lista los datos de cada cliente con su estado actual.</p>
                        </div>
                    </div>
                </a>
            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>