<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: ../main.php");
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
    <title>Nuevo cliente</title>
</head>
<body>
<form action="../accions/createCliente.php" method="post">
    <h1>Formulario de nuevo cliente</h1>
    <p><?= $_GET['error'] ?? '' ?></p>

    <label for="nombre">Nombre:</label>
    <p><input type="text" name="nombre" id="nombre" required /></p>

    <label for="username">Usuario:</label>
    <p><input type="text" name="username" id="username" required /></p>

    <label for="password">Contraseña:</label>
    <p><input type="password" name="password" id="password" required /></p>

    <label for="maxAlquileresConcurrentes">Nº máx de alquileres a la vez (mín: 1 - max: 3):</label>
    <p><input type="number" name="maxAlquileresConcurrentes" id="maxAlquileresConcurrentes" value="3" min="1" max="3" /></p>

    <button type="submit" name="crearCliente" value="crearCliente">Añadir nuevo cliente</button>

</form>

<p><a href="../mainAdmin.php">Volver atrás</a></p>

</body>
</html>
