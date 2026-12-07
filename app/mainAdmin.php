<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: main.php");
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
    <title>Main admin</title>
</head>
<body>
    <h1>Bienvenido <?= $_SESSION['user'] ?></h1>

    <?php if (!empty($_GET['mensaje'])): ?>
        <p><strong><?= htmlspecialchars($_GET['mensaje']) ?></strong></p>
    <?php endif; ?>

    <p><a href="forms/formCreateCliente.php">Añadir un nuevo cliente</a></p>
    <p><a href="logout.php">Cerrar sesión</a></p>

    <h2>Listado de clientes</h2>
    <ul>
        <?php
        foreach ($_SESSION['clientes'] as $cliente){
            echo "<li>ID: " . $cliente['id'] .
                    " || Nombre: " . $cliente['nombre'] .
                    " -- usuario: " . $cliente['user'] .
                    " || Num. vehículos alquilados: " . $cliente['numVehiculosAlquilados'] .
                    "</li>";

            echo "--> <a href='forms/formUpdateCliente.php?id=" . $cliente['id'] . "'>Modificar cliente</a>";
            echo " --> <a class='eliminarCliente' href='accions/removeCliente.php?id=" . $cliente['id'] . "'>Eliminar cliente</a>";
            echo "<hr/>";
        }
        ?>
    </ul>

    <h2>Listado de vehículos</h2>
    <ul>
        <?php
        foreach ($_SESSION['vehiculos'] as $vehiculo){
            echo "<li>Vehículo: " . $vehiculo['titulo'] .
                    " || Categoría: " . $vehiculo['categoria'] .
                    " || Precio: " . $vehiculo['precio'] . " €</li>";
            echo "<hr/>";
        }
        ?>
    </ul>

    <script src="scripts/confirmaBorrado.js"></script>
</body>
</html>
