<?php
require_once __DIR__ . "/../vendor/autoload.php";
use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;
use Dwes\AlquilerMovilidad\Data\VehiculoDataAccess;
use Dwes\AlquilerMovilidad\Util\VehiculoHelper;

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if (!isset($_SESSION['cliente_id'])) {
    header("Location: main.php");
    exit;
}

try {
    $clienteDAO = new ClienteDataAccess();
    $vehiculoDAO = new VehiculoDataAccess();

    $cliente = $clienteDAO->getClientePorId((int) $_SESSION['cliente_id']);
    if ($cliente === null) {
        header("Location: logout.php");
        exit;
    }

    $alquileres = $vehiculoDAO->getVehiculosPorCliente($cliente->getNumero());
    $disponibles = $vehiculoDAO->getVehiculosDisponibles();

} catch (PDOException $e) {
    header("Location: index.php?error=ERROR: No se pudieron cargar los datos del cliente");
    exit;
}

$cupoLleno = count($alquileres) >= $cliente->getMaxAlquilerConcurrente();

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
<h1>Bienvenido <?= htmlspecialchars($cliente->getNombre()) ?></h1>

<?php
if (!empty($_GET['mensaje'])) {
    echo "<p><strong>" . htmlspecialchars($_GET['mensaje']) . "</strong></p>";
}

if (!empty($_GET['error'])) {
    echo "<p><strong>" . htmlspecialchars($_GET['error']) . "</strong></p>";
}
?>

<p>Alquileres actuales: <strong><?= count($alquileres) ?> / <?= $cliente->getMaxAlquilerConcurrente() ?></strong></p>
<p><a href="logout.php">Cerrar sesión</a></p>
<p><a href="forms/formUpdateCliente.php">Modificar mis datos</a></p>


<h2>Mis vehículos alquilados</h2>
<?php
if (empty($alquileres)) {
    echo "<p>No tienes ningún vehículo alquilado actualmente</p>";
} else {
    echo "<ul>";

    foreach ($alquileres as $vehiculo) {
        $info = VehiculoHelper::obtenerInfo($vehiculo);

        echo "<li>Vehículo: " . htmlspecialchars($vehiculo->titulo) .
                " || Categoría: " . $info['categoria'] .
                " || Detalles: " . htmlspecialchars($info['detalle']) .
                " || Precio: " . $vehiculo->getPrecio() . " €</li>";
        echo "--> <a href='accions/devolverVehiculo.php?id=" . $vehiculo->getNumero() . "'>Devolver vehículo</a>";
        echo "<hr/>";
    }
    echo "</ul>";
}
?>

<h2>Vehículos disponibles para alquilar</h2>

<?php
if ($cupoLleno) {
    echo "<p><em>Has alcanzado tu cupo máximo de alquileres. Devuelve algún vehículo para poder alquilar otro.</em></p>";
}

if (empty($disponibles)) {
    echo "<p>No hay vehículos disponibles en este momento</p>";

} else {
    echo "<ul>";

    foreach ($disponibles as $vehiculo) {
        $info = VehiculoHelper::obtenerInfo($vehiculo);

        echo "<li>Vehículo: " . htmlspecialchars($vehiculo->titulo) .
                " || Categoría: " . $info['categoria'] .
                " || Detalles: " . htmlspecialchars($info['detalle']) .
                " || Precio: " . $vehiculo->getPrecio() . " €</li>";

        if (!$cupoLleno) {
            echo "--> <a href='accions/alquilarVehiculo.php?id=" . $vehiculo->getNumero() . "'>Alquilar vehículo</a>";
        }

        echo "<hr/>";
    }

    echo "</ul>";
}
?>


</body>
</html>
