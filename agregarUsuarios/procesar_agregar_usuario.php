<?php
session_start();
require_once "../config/conexion.php";
require_once "../usuarios.php";

// Verificar que se envió por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form_agregar_usuario.php?error=No+se+envió+el+formulario");
    exit;
}

$username = trim($_POST["username"] ?? "");
$pass     = $_POST["pass"] ?? "";
$role     = $_POST["role"] ?? 1;

if ($username === "" || $pass === "") {
    header("Location: form_agregar_usuario.php?error=Campos+vacíos");
    exit;
}

try {
    $usuario = new Usuario($username, $pass, $role);
    $usuario->guardar();

    header("Location: form_agregar_usuario.php?ok=1");
    exit;
} catch (Throwable $e) {
    header("Location: form_agregar_usuario.php?error=" . urlencode($e->getMessage()));
    exit;
}
