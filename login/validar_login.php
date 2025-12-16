<?php
session_start();
require_once "../usuarios.php";

// Solo procesar si se envió el formulario por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? '');
    $pass = trim($_POST["pass"] ?? '');

    // Verificar que no estén vacíos
    if (empty($username) || empty($pass)) {
        $_SESSION["error_login"] = "Debes ingresar tu nombre y contraseña.";
        header("Location: login.php");
        exit;
    }

    // Buscar usuario por nombre
    $usuario = Usuario::buscarPorUsername($username);

    // Validar credenciales
    if ($usuario && password_verify($pass, $usuario->getPass())) {
        $_SESSION["username"] = $usuario->getUsername();
        header("Location: ../layout.php");
        exit;
    } else {
        $_SESSION["error_login"] = "Nombre o contraseña incorrectos.";
        header("Location: login.php");
        exit;
    }
} else {
    // Si alguien accede directamente sin enviar el formulario
    header("Location: ../index.php");
    exit;
}
