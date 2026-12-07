<?php

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: ../main.php");
    exit;
}

if (!isset($_POST['crearCliente'])) {
    header("Location: ../forms/formCreateCliente.php");
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$user = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
$maxAlquileresConcurrentes = (int)($_POST['maxAlquileresConcurrentes'] ?? 3);

if (empty($nombre) || empty($user) || empty($password)) {
    header("Location: ../forms/formCreateCliente.php?error=Falta algun campo por rellenar");
    exit;
}

if ($maxAlquileresConcurrentes < 1 || $maxAlquileresConcurrentes > 3) {
    header("Location: ../forms/formCreateCliente.php?error=El minimo de alquileres permitido es 1 y el maximo 3");
    exit;
}

if ($user === 'admin' || $user === 'usuario') {
    header("Location: ../forms/formCreateCliente.php?error=Ese nombre de usuario ya esta en uso");
    exit;
}

foreach ($_SESSION['clientes'] as $cliente) {
    if ($cliente['user'] === $user) {
        header("Location: ../forms/formCreateCliente.php?error=Ese nombre de usuario ya esta en uso");
        exit;
    }
}

$nuevoId = empty($_SESSION['clientes']) ? 1 : max(array_keys($_SESSION['clientes'])) + 1;

$_SESSION['clientes'][$nuevoId] = [
    'nombre' => $nombre,
    'id' => $nuevoId,
    'user' => $user,
    'password' => $password,
    'maxAlquilerConcurrente' => $maxAlquileresConcurrentes,
    'numVehiculosAlquilados' => 0,
    'vehiculosAlquilados' => [],
];

header("Location: ../mainAdmin.php");
exit;


