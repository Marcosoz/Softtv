<?php
session_start();

// Destruye todas las variables de sesión
$_SESSION = [];

// Destruye la sesión por completo
session_destroy();

// Redirige al login
header("location: ../index.php");
exit;
