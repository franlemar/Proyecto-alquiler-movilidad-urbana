<?php
require_once __DIR__ . '/../vendor/autoload.php';
use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: main.php");
    exit;
}

$clientes = [];
$error = '';

try {
    $clienteDAO = new ClienteDataAccess();
    $clientes = $clienteDAO->getAllClientes();
} catch (PDOException $e) {
    $error = 'Error al cargar los clientes desde la base de datos.';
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
    <h1>Bienvenido <?= htmlspecialchars($_SESSION['user']) ?></h1>

    <?php if (!empty($_GET['mensaje'])): ?>
        <p><strong><?= htmlspecialchars($_GET['mensaje']) ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p><strong><?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>

    <p><a href="forms/formCreateCliente.php">Añadir un nuevo cliente</a></p>
    <p><a href="logout.php">Cerrar sesión</a></p>

    <h2>Listado de clientes</h2>
    <ul>
        <?php
        foreach ($clientes as $cliente) {
            echo "<li>ID: " . $cliente->getNumero() .
                    " || Nombre: " . htmlspecialchars($cliente->getNombre()) .
                    " -- usuario: " . htmlspecialchars($cliente->getUser()) .
                    " || Num. vehículos alquilados: " . $cliente->getNumVehiculosAlquilados() .
                    "</li>";

            echo "--> <a href='forms/formUpdateCliente.php?id=" . $cliente->getNumero() . "'>Modificar cliente</a>";
            echo " --> <a class='eliminarCliente' href='accions/removeCliente.php?id=" . $cliente->getNumero() . "'>Eliminar cliente</a>";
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
