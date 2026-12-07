<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

$esAdmin = ($_SESSION['rol'] === 'admin');
if (!$esAdmin && !isset($_SESSION['cliente'])) {
    header("Location: ../main.php");
    exit;
}

if(!isset($_POST['modificarCliente'])){
    header("Location: " . ($esAdmin ? "../mainAdmin.php" : "../forms/formUpdateCliente.php"));
    exit;
}

if($esAdmin){
    $id = (int) ($_POST['id'] ?? 0);

    if(!isset($_SESSION['clientes'][$id])){
        header("Location: ../mainAdmin.php");
        exit;
    }

    $urlError = "../forms/formUpdateCliente.php?id=" . $id . "&error=";
} else {
    $id = $_SESSION['cliente']['id'];

    $urlError = "../forms/formUpdateCliente.php?error=";
}

$nombre = trim($_POST['nombre'] ?? '');
$user = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($nombre) || empty($user) || empty($password)) {
    header("Location: " . $urlError . "Falta algun campo por rellenar");
    exit;
}

if ($esAdmin) {
    $maxAlquileresConcurrentes = (int) ($_POST['maxAlquileresConcurrentes'] ?? 3);

    if ($maxAlquileresConcurrentes < 1 || $maxAlquileresConcurrentes > 3) {
        header("Location: " . $urlError . "El minimo de alquileres permitido es 1 y el maximo 3");
        exit;
    }
}

if ($user === 'admin' || $user === 'usuario') {
    header("Location: " . $urlError . "Ese nombre de usuario ya esta en uso");
    exit;
}

foreach ($_SESSION['clientes'] as $cliente) {
    if ($cliente['user'] === $user && $cliente['id'] !== $id) {
        header("Location: " . $urlError . "Ese nombre de usuario ya esta en uso");
        exit;
    }
}

if ($esAdmin) {
    $_SESSION['clientes'][$id]['nombre'] = $nombre;
    $_SESSION['clientes'][$id]['user'] = $user;
    $_SESSION['clientes'][$id]['password'] = $password;
    $_SESSION['clientes'][$id]['maxAlquilerConcurrente'] = $maxAlquileresConcurrentes;

    header("Location: ../mainAdmin.php");
    exit;
} else {
    $_SESSION['cliente']['nombre'] = $nombre;
    $_SESSION['cliente']['user'] = $user;
    $_SESSION['cliente']['password'] = $password;

    $_SESSION['clientes'][$id]['nombre'] = $nombre;
    $_SESSION['clientes'][$id]['user'] = $user;
    $_SESSION['clientes'][$id]['password'] = $password;

    $_SESSION['user'] = $user;

    header("Location: ../mainCliente.php");
    exit;
}
