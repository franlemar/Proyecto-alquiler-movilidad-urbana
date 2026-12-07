<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

$esAdmin = ($_SESSION['rol'] === 'admin');
if (!$esAdmin && !isset($_SESSION['cliente'])) {
    header("Location: ../main.php");
    exit;
}

if ($esAdmin) {
    $id = (int)($_GET['id'] ?? 0);

    if (!isset($_SESSION['clientes'][$id])) {
        header("Location: ../mainAdmin.php");
        exit;
    }

    $clienteModificar = $_SESSION['clientes'][$id];
}

if (!$esAdmin && ($_SESSION['rol']) === 'cliente') {
    $clienteModificar = $_SESSION['cliente'];
}

$urlAtras = $esAdmin ? '../mainAdmin.php' : '../mainCliente.php';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Modificar cliente</title>
</head>
<body>
<form action="../accions/updateCliente.php" method="post">
    <h1>Formulario para modificar datos de cliente</h1>
    <p><?= $_GET['error'] ?? '' ?></p>

    <label for="nombre">Nombre:</label>
    <p><input type="text" name="nombre" id="nombre" value="<?= $clienteModificar['nombre'] ?>" required/></p>

    <label for="username">Usuario:</label>
    <p><input type="text" name="username" id="username" value="<?= $clienteModificar['user'] ?>" required/></p>

    <label for="password">Contraseña:</label>
    <p><input type="password" name="password" id="password" value="<?= $clienteModificar['password'] ?>" required/></p>

    <?php
    if ($esAdmin) {
        echo "<input type='hidden' name='id' value='" . $clienteModificar['id'] . "'>";

        echo "<label for='maxAlquileresConcurrentes'>Nº máx de alquileres a la vez (mín: 1 - max: 3):</label>";
        echo "<p><input type='number' name='maxAlquileresConcurrentes' id='maxAlquileresConcurrentes' " .
                "value='" . $clienteModificar['maxAlquilerConcurrente'] . "' min='1' max='3' /></p>";
    }
    ?>

    <button type="submit" name="modificarCliente" value="modificarCliente">Modificar datos cliente</button>

</form>

<p><a href="<?= $urlAtras ?>">Volver atrás</a></p>
</body>
</html>

