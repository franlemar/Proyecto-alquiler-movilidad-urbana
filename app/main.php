<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Main proyecto</title>
</head>
<body>
    <h1>Bienvenido <?= $_SESSION['user']?></h1>

    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
