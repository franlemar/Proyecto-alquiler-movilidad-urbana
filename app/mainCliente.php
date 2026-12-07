<?php
include_once __DIR__ . "/../vendor/autoload.php";
use Dwes\AlquilerMovilidad\Model\Cliente;

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if (!isset($_SESSION['cliente'])) {
    header("Location: main.php");
    exit;
}

$datosCliente = $_SESSION['cliente'];
$vehiculosCliente = [];

foreach ($datosCliente['vehiculosAlquilados'] as $idVehiculo) {
    if (isset($_SESSION['vehiculos'][$idVehiculo])) {
        $vehiculosCliente[] = $_SESSION['vehiculos'][$idVehiculo];
    }
}

$cliente = new Cliente(
        $datosCliente['nombre'],
        $datosCliente['id'],
        $datosCliente['user'],
        $datosCliente['password'],
        $datosCliente['maxAlquilerConcurrente'],
        $datosCliente['numVehiculosAlquilados'],
        $vehiculosCliente);

$alquileres = $cliente->getAlquileres();

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Main Cliente</title>
</head>
<body>
<h1>Bienvenido <?= $cliente->getNombre() ?></h1>
<p><a href="logout.php">Cerrar sesión</a></p>
<p><a href="forms/formUpdateCliente.php">Modificar mis datos</a></p>


<h2>Mis vehículos alquilados</h2>
<?php
if (empty($alquileres)) {
    echo "<p>No tienes ningún vehículo alquilado actualmente</p>";

} else {
    echo "<ul>";
    foreach ($alquileres as $vehiculo) {
        echo "<li>Vehículo: " . $vehiculo['titulo'] .
                " || Categoría: " . $vehiculo['categoria'] .
                " || Precio: " . $vehiculo['precio'] . " €</li>";
        echo "<hr/>";
    }
    echo "</ul>";
}

?>


</body>
</html>
