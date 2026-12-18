<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;
use Dwes\AlquilerMovilidad\Data\VehiculoDataAccess;

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: ../main.php");
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

if ($id > 0) {
    try {
        $vehiculoDAO = new VehiculoDataAccess();
        $clienteDAO = new ClienteDataAccess();

        $vehiculoDAO->liberarVehiculosDeCliente($id);
        $clienteDAO->deleteCliente($id);

        header("Location: ../mainAdmin.php?mensaje=" . urlencode("Cliente eliminado correctamente."));
        exit;
    } catch (PDOException $e) {
        header("Location: ../mainAdmin.php?mensaje=" . urlencode("Error en la base de datos al eliminar el cliente."));
        exit;
    }
}

header("Location: ../mainAdmin.php");
exit;
