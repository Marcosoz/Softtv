<?php
require_once "config/config.php";
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background-image: url('img/14622.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            font-family: Arial, sans-serif;
            color: white;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.8);
        }

        h1 {
            font-size: 42px;
            margin-bottom: 25px;
        }

        .btn-inicio {
            background: rgba(0, 0, 0, 0.65);
            padding: 15px 30px;
            border-radius: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: 0.3s;
        }

        .btn-inicio:hover {
            background: rgba(0, 0, 0, 0.85);
        }
    </style>
</head>

<body>

    <h1>Bienvenido al sistema</h1>

    <a class="btn-inicio" href="<?= BASE_URL ?>/login.php">
        Ingresar
    </a>

</body>

</html>