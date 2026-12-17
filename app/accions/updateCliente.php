<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;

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

if (!isset($_POST['modificarCliente'])) {
    header("Location: " . ($esAdmin ? "../mainAdmin.php" : "../forms/formUpdateCliente.php"));
    exit;
}

if ($esAdmin) {
    $id = (int) ($_POST['id'] ?? 0);
    $urlError = "../forms/formUpdateCliente.php?id=" . $id . "&error=";

} else {
    $id = (int) $_SESSION['cliente_id'];
    $urlError = "../forms/formUpdateCliente.php?error=";
}

$nombre = trim($_POST['nombre'] ?? '');
$user = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($nombre) || empty($user)) {
    header("Location: " . $urlError . urlencode("Falta algún campo por rellenar"));
    exit;
}

if ($esAdmin) {
    $maxAlquileresConcurrentes = (int) ($_POST['maxAlquileresConcurrentes'] ?? 3);

    if ($maxAlquileresConcurrentes < 1 || $maxAlquileresConcurrentes > 3) {
        header("Location: " . $urlError . urlencode("El mínimo de alquileres permitido es 1 y el máximo 3"));
        exit;
    }
}

if ($user === 'admin' || $user === 'usuario') {
    header("Location: " . $urlError . urlencode("Ese nombre de usuario ya está en uso"));
    exit;
}

try {
    $clienteDAO = new ClienteDataAccess();
    $cliente = $clienteDAO->getClientePorId($id);

    if ($cliente === null) {
        header("Location: " . ($esAdmin ? "../mainAdmin.php" : "../logout.php"));
        exit;
    }

    $clienteExistente = $clienteDAO->getClientePorUser($user);
    if ($clienteExistente !== null && $clienteExistente->getNumero() !== $id) {
        header("Location: " . $urlError . urlencode("Ese nombre de usuario ya está en uso"));
        exit;
    }

    $cliente->setNombre($nombre);
    $cliente->setUser($user);

    if ($password !== '') {
        $cliente->setPassword(password_hash($password, PASSWORD_DEFAULT));
    }

    if ($esAdmin) {
        $cliente->setMaxAlquilerConcurrente($maxAlquileresConcurrentes);
    }

    $clienteDAO->updateCliente($cliente);

} catch (PDOException $e) {
    header("Location: " . $urlError . urlencode("Error en la base de datos al modificar el cliente"));
    exit;
}

if ($esAdmin) {
    header("Location: ../mainAdmin.php?mensaje=" . urlencode("Cliente modificado correctamente."));
    exit;

} else {
    $_SESSION['user'] = $user;
    header("Location: ../mainCliente.php");
    exit;
}
