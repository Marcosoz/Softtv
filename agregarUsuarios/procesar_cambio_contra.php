<?php
session_start();
require_once "../config/conexion.php";

try {
    if (!isset($_SESSION["username"])) {
        throw new Exception("Usuario no autenticado.");
    }

    $id = $_SESSION["username"];
    $actual = $_POST["actual"] ?? "";
    $nueva = $_POST["nueva"] ?? "";
    $repetir = $_POST["repetir"] ?? "";

    if ($nueva !== $repetir) {
        throw new Exception("Las contraseñas nuevas no coinciden.");
    }

    $pdo = new Conexion();

    // Traer contraseña actual
    $stmt = $pdo->prepare("SELECT pass FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($actual, $user["pass"])) {
        throw new Exception("La contraseña actual es incorrecta.");
    }

    // Guardar contraseña nueva (encriptada)
    $nuevaHash = password_hash($nueva, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE usuarios SET pass = ? WHERE id = ?");
    $stmt->execute([$nuevaHash, $id]);

    header("Location: cambio_contra.php?ok=1");
    exit;
} catch (Exception $e) {
    $error = urlencode($e->getMessage());
    header("Location: cambio_contra.php?error=$error");
    exit;
}
