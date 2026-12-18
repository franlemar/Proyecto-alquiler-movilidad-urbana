<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;
use Dwes\AlquilerMovilidad\Data\VehiculoDataAccess;
use Dwes\AlquilerMovilidad\Util\VehiculoHelper;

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
$vehiculos = [];
$nombresClientes = [];
$error = '';

try {
    $clienteDAO = new ClienteDataAccess();
    $vehiculoDAO = new VehiculoDataAccess();

    $clientes = $clienteDAO->getAllClientes();
    $vehiculos = $vehiculoDAO->getAllVehiculos();

    foreach ($clientes as $c) {
        $nombresClientes[$c->getNumero()] = $c->getNombre();
    }
} catch (PDOException $e) {
    $error = 'Error al cargar los datos desde la base de datos.';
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

<?php
if (!empty($_GET['mensaje'])) {
    echo "<p><strong>" . htmlspecialchars($_GET['mensaje']) . "</strong></p>";
}
if (!empty($_GET['error'])) {
    echo "<p><strong>" . htmlspecialchars($_GET['error']) . "</strong></p>";
}
if (!empty($error)) {
    echo "<p><strong>" . htmlspecialchars($error) . "</strong></p>";
}
?>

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
    foreach ($vehiculos as $vehiculo) {
        $info = VehiculoHelper::obtenerInfo($vehiculo);

        echo "<li>ID: " . $vehiculo->getNumero() .
                " || Vehículo: " . htmlspecialchars($vehiculo->titulo) .
                " || Categoría: " . $info['categoria'] .
                " || Detalles: " . htmlspecialchars($info['detalle']) .
                " || Precio: " . $vehiculo->getPrecio() . " €";

        if ($vehiculo->alquilado) {
            $nombrePropietario = $nombresClientes[$vehiculo->getClienteId()] ?? 'Desconocido';
            echo " || Estado: Alquilado a " . htmlspecialchars($nombrePropietario) . "</li>";
            echo "--> <a href='accions/devolverVehiculo.php?id=" . $vehiculo->getNumero() . "'>Devolver vehículo</a>";
        } else {
            echo " || Estado: Disponible</li>";
        }

        echo "<hr/>";
    }
    
    ?>
</ul>

<script src="scripts/confirmaBorrado.js"></script>
</body>
</html>
