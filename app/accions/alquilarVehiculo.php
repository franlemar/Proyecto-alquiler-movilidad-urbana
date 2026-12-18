<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;
use Dwes\AlquilerMovilidad\Data\VehiculoDataAccess;

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if (!isset($_SESSION['cliente_id'])) {
    header("Location: ../main.php");
    exit;
}

$idVehiculo = (int) ($_GET['id'] ?? 0);
$idCliente = (int) $_SESSION['cliente_id'];

if ($idVehiculo <= 0) {
    header("Location: ../mainCliente.php");
    exit;
}

try {
    $clienteDAO = new ClienteDataAccess();
    $vehiculoDAO = new VehiculoDataAccess();

    $cliente = $clienteDAO->getClientePorId($idCliente);
    $vehiculo = $vehiculoDAO->getVehiculoPorId($idVehiculo);

    if ($cliente === null || $vehiculo === null) {
        header("Location: ../mainCliente.php?error=" . urlencode("Cliente o vehículo no encontrado."));
        exit;
    }

    if ($vehiculo->alquilado) {
        header("Location: ../mainCliente.php?error=" . urlencode("Ese vehículo ya está alquilado."));
        exit;
    }

    $alquileresActuales = count($vehiculoDAO->getVehiculosPorCliente($idCliente));
    if ($alquileresActuales >= $cliente->getMaxAlquilerConcurrente()) {
        header("Location: ../mainCliente.php?error=" . urlencode("Has superado tu cupo máximo de alquileres."));
        exit;
    }

    $vehiculo->alquilado = true;
    $vehiculo->setClienteId($idCliente);
    $vehiculoDAO->updateVehiculo($vehiculo);

    $cliente->setNumVehiculosAlquilados($alquileresActuales + 1);
    $clienteDAO->updateCliente($cliente);

    header("Location: ../mainCliente.php?mensaje=" . urlencode("Has alquilado " . $vehiculo->titulo . " correctamente."));
    exit;
} catch (PDOException $e) {
    header("Location: ../mainCliente.php?error=" . urlencode("Error en la base de datos al realizar el alquiler."));
    exit;
}
