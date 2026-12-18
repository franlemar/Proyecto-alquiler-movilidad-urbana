<?php
require_once __DIR__ . '/../vendor/autoload.php';
include_once "accounts.php";
use Dwes\AlquilerMovilidad\Data\ClienteDataAccess;

//si no ha entrado por el formulario de login...
if (!isset($_POST['enviar'])) {
    header("Location: index.php");
    exit;
}

$user = trim($_POST['user'] ?? '');
$password = $_POST['password'] ?? '';

//si hay algún dato vacío...
if (empty($user) || empty($password)) {
    header("Location: index.php?error=ERROR: Algun campo esta vacio");
    exit;
}

//si la cuenta se valida...
if (validaCuenta($users, $user, $password)) {
    session_start();
    $_SESSION['user'] = $user;
    $_SESSION['rol'] = $users[$user]['rol'];

    if ($_SESSION['rol'] === 'admin') {
        header("Location: mainAdmin.php");
        exit;
    }

    header("Location: main.php");
    exit;
}

//si no es cuenta fija, buscamos el cliente en la BDD
try {
    $clienteDAO = new ClienteDataAccess();
    $cliente = $clienteDAO->getClientePorUser($user);

    if ($cliente !== null && password_verify($password, $cliente->getPassword())) {
        session_start();
        $_SESSION['user'] = $cliente->getUser();
        $_SESSION['rol'] = 'cliente';
        $_SESSION['cliente_id'] = $cliente->getNumero();

        header("Location: mainCliente.php");
        exit;
    }
} catch (PDOException $e) {
    header("Location: index.php?error=ERROR: No se ha podido conectar con la base de datos");
    exit;
}

//si no se cumple nada, de vuelta al index con un error
header("Location: index.php?error=ERROR: Datos incorrectos. Revise los campos");
exit;


