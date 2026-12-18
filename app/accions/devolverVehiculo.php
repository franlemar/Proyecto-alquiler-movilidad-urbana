<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;
use Dwes\AlquilerMovilidad\Data\VehiculoDataAccess;

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

$esAdmin = ($_SESSION['rol'] === 'admin');
if (!$esAdmin && !isset($_SESSION['cliente_id'])) {
    header("Location: ../main.php");
    exit;
}

$urlDestino = $esAdmin ? '../mainAdmin.php' : '../mainCliente.php';
$idVehiculo = (int) ($_GET['id'] ?? 0);

if ($idVehiculo <= 0) {
    header("Location: " . $urlDestino);
    exit;
}

try {
    $vehiculoDAO = new VehiculoDataAccess();
    $clienteDAO = new ClienteDataAccess();

    $vehiculo = $vehiculoDAO->getVehiculoPorId($idVehiculo);
    if ($vehiculo === null || !$vehiculo->alquilado) {
        header("Location: " . $urlDestino . "?error=" . urlencode("Ese vehículo no está alquilado."));
        exit;
    }

    if (!$esAdmin && $vehiculo->getClienteId() !== (int) $_SESSION['cliente_id']) {
        header("Location: " . $urlDestino . "?error=" . urlencode("No puedes devolver un vehículo de otro cliente."));
        exit;
    }

    $propietarioId = $vehiculo->getClienteId();

    $vehiculo->alquilado = false;
    $vehiculo->setClienteId(null);
    $vehiculoDAO->updateVehiculo($vehiculo);

    if ($propietarioId !== null) {
        $cliente = $clienteDAO->getClientePorId($propietarioId);
        if ($cliente !== null) {
            $alquileresRestantes = count($vehiculoDAO->getVehiculosPorCliente($propietarioId));
            $cliente->setNumVehiculosAlquilados($alquileresRestantes);
            $clienteDAO->updateCliente($cliente);
        }
    }

    header("Location: " . $urlDestino . "?mensaje=" . urlencode("Vehículo " . $vehiculo->titulo . " devuelto correctamente."));
    exit;

} catch (PDOException $e) {
    header("Location: " . $urlDestino . "?error=" . urlencode("Error en la base de datos al devolver el vehículo."));
    exit;
}
