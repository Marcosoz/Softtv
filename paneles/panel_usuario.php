<?php
session_start();
require_once "../config/conexion.php";
require_once "../usuarios.php";

/* ===== VALIDAR SESIÓN ===== */
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

/* ===== CARGAR USUARIO ===== */
$usuario = Usuario::buscarPorUsername($_SESSION['username']);
if (!$usuario) {
    die('Usuario no encontrado.');
}

$mensaje_datos = null;
$mensaje_pass  = null;
$tipo_alerta_datos = 'success';
$tipo_alerta_pass  = 'success';

/* ===== PROCESAR FORMULARIO DE DATOS PERSONALES ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_datos'])) {

    $usuario->setEmail($_POST['email'] ?? null);
    $usuario->setDireccion($_POST['direccion'] ?? null);
    $usuario->setTelefono($_POST['telefono'] ?? null);
    $usuario->setFechaNacimiento($_POST['fecha_nacimiento'] ?? null);

    /* ===== FOTO CON REDIMENSIONAMIENTO AUTOMÁTICO ===== */
    if (!empty($_FILES['foto']['tmp_name'])) {
        $archivo = $_FILES['foto']['tmp_name'];
        $info = getimagesize($archivo);

        if ($info !== false) {
            $tipo = $info[2]; // Tipo de imagen
            switch ($tipo) {
                case IMAGETYPE_JPEG:
                    $img = imagecreatefromjpeg($archivo);
                    break;
                case IMAGETYPE_PNG:
                    $img = imagecreatefrompng($archivo);
                    break;
                case IMAGETYPE_GIF:
                    $img = imagecreatefromgif($archivo);
                    break;
                default:
                    $img = null; // Tipo no soportado
            }

            if ($img) {
                $w = imagesx($img);
                $h = imagesy($img);
                $maxWidth = 800;

                if ($w > $maxWidth) {
                    $ratio = $maxWidth / $w;
                    $newWidth = $maxWidth;
                    $newHeight = $h * $ratio;

                    $tmp = imagecreatetruecolor($newWidth, $newHeight);
                    imagecopyresampled($tmp, $img, 0, 0, 0, 0, $newWidth, $newHeight, $w, $h);
                    ob_start();
                    imagejpeg($tmp, null, 85); // Calidad 85%
                    $fotoBinaria = ob_get_clean();
                    imagedestroy($tmp);
                    imagedestroy($img);
                } else {
                    $fotoBinaria = file_get_contents($archivo);
                }

                $usuario->setFoto($fotoBinaria);
            }
        }
    }

    $usuario->guardar();
    $mensaje_datos = 'Datos actualizados correctamente.';
}

/* ===== PROCESAR FORMULARIO DE CAMBIO DE CONTRASEÑA ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cambiar_password'])) {

    $actual  = $_POST['actual'] ?? '';
    $nueva   = $_POST['nueva'] ?? '';
    $repetir = $_POST['repetir'] ?? '';

    if (!password_verify($actual, $usuario->getPass())) {
        $mensaje_pass = 'La contraseña actual es incorrecta.';
        $tipo_alerta_pass = 'danger';
    } elseif ($nueva !== $repetir) {
        $mensaje_pass = 'La nueva contraseña y la confirmación no coinciden.';
        $tipo_alerta_pass = 'danger';
    } elseif (strlen($nueva) < 6) {
        $mensaje_pass = 'La nueva contraseña debe tener al menos 6 caracteres.';
        $tipo_alerta_pass = 'danger';
    } else {
        $usuario->setPass($nueva);
        $usuario->guardar();
        $mensaje_pass = 'Contraseña actualizada correctamente.';
        $tipo_alerta_pass = 'success';
    }
}

/* ===== FOTO EN BASE64 ===== */
$fotoBase64 = null;
if ($usuario->getFoto()) {
    $fotoBase64 = 'data:image/jpeg;base64,' . base64_encode($usuario->getFoto());
}

/* ===== DATOS DE SESIÓN ===== */
$nombre_usuario = $usuario->getUsername();
$rol_usuario = $usuario->getRol();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de usuario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .profile-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #0d6efd;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <div class="container mt-5">

        <!-- ========= ENCABEZADO ========= -->
        <div class="card mb-4 shadow-sm text-center p-4">
            <h4 class="mb-3">Hola, <strong><?= htmlspecialchars($nombre_usuario) ?></strong></h4>

            <div class="d-flex flex-column align-items-center">

                <!-- Foto centrada -->
                <img id="preview-foto" src="<?= $fotoBase64 ?? '../assets/img/user_default.png' ?>"
                    class="profile-img mb-3" alt="Tu Foto">

                <!-- Formulario cambiar foto -->
                <form method="POST" enctype="multipart/form-data" class="w-50">
                    <input type="file" id="foto-input" name="foto" class="form-control form-control-sm mb-2" accept="image/*">
                    <button type="submit" name="guardar_datos" class="btn btn-outline-primary btn-sm w-100">
                        Cambiar foto
                    </button>
                </form>

                <a href="../layout.php" class="btn btn-secondary mb-3">
                    <i class="bi bi-arrow-left-circle"></i> Volver al inicio
                </a>

            </div>
        </div>

        <script>
            const inputFoto = document.getElementById('foto-input');
            const previewFoto = document.getElementById('preview-foto');

            inputFoto.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewFoto.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        </script>

        <!-- ========= BODY ========= -->
        <div class="row">

            <!-- ===== IZQUIERDA: DATOS PERSONALES ===== -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white">Datos personales</div>
                    <div class="card-body">

                        <?php if (!empty($mensaje_datos)): ?>
                            <div class="alert alert-success">
                                <?= htmlspecialchars($mensaje_datos) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="<?= htmlspecialchars($usuario->getEmail()) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="direccion" class="form-control"
                                    value="<?= htmlspecialchars($usuario->getDireccion()) ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control"
                                    value="<?= htmlspecialchars($usuario->getTelefono() ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Fecha de nacimiento</label>
                                <input type="date" name="fecha_nacimiento" class="form-control"
                                    value="<?= htmlspecialchars($usuario->getFechaNacimiento() ?? '') ?>">
                            </div>

                            <button type="submit" name="guardar_datos" class="btn btn-primary w-100">
                                Guardar cambios
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ===== DERECHA: CUENTA Y CAMBIO DE CONTRASEÑA ===== -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-secondary text-white">Cuenta</div>
                    <div class="card-body">

                        <div class="mb-3"><strong>Usuario:</strong> <?= htmlspecialchars($usuario->getUsername()) ?></div>

                        <div class="mb-3">
                            <strong>Rol:</strong>
                            <span class="badge bg-success">
                                <?php
                                $roles = [1 => 'Administrador', 2 => 'Usuario'];
                                echo htmlspecialchars($roles[$rol_usuario] ?? 'Desconocido');
                                ?>
                            </span>
                        </div>

                        <hr>

                        <h6>Cambiar contraseña</h6>

                        <?php if ($mensaje_pass): ?>
                            <div class="alert alert-<?= $tipo_alerta_pass ?>"><?= htmlspecialchars($mensaje_pass) ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <input type="password" name="actual" class="form-control" placeholder="Contraseña actual" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" name="nueva" class="form-control" placeholder="Nueva contraseña" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" name="repetir" class="form-control" placeholder="Repetir contraseña" required>
                            </div>
                            <button type="submit" name="cambiar_password" class="btn btn-warning w-100">Actualizar contraseña</button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</body>

</html>