<?php
session_start();

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: ../main.php");
    exit;
}

$vieneDeCorreo = isset($_GET['validado']) && $_GET['validado'] === '1';
$vieneDeFormulario = isset($_POST['crearCliente']);

if (!$vieneDeCorreo && !$vieneDeFormulario) {
    header("Location: ../forms/formCreateCliente.php");
    exit;
}

$origen = $vieneDeCorreo ? $_GET : $_POST;

$nombre = trim($origen['nombre'] ?? '');
$user = trim($origen['username'] ?? '');
$password = trim($origen['password'] ?? '');
$maxAlquileresConcurrentes = (int)($origen['maxAlquileresConcurrentes'] ?? 3);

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

if($vieneDeCorreo){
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
}

$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$urlBase = $protocolo . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['SCRIPT_NAME'];

$parametros = http_build_query([
    'validado' => 1,
    'nombre' => $nombre,
    'username' => $user,
    'password' => $password,
    'maxAlquileresConcurrentes' => $maxAlquileresConcurrentes,
]);

$enlaceConfirmacion = $urlBase . '?' . $parametros;

try {
    $resend = Resend::client(RESEND_API_KEY);

    $resend->emails->send([
        'from' => 'Alquiler Movilidad <onboarding@resend.dev>',
        'to' => [RESEND_EMAIL_TO],
        'subject' => 'Confirma el alta del nuevo cliente',
        'html' => "
            <h2>Confirmación de registro</h2>
            <p>Se ha solicitado crear el cliente <strong>" . htmlspecialchars($nombre) . "</strong> (usuario: " . htmlspecialchars($user) . ").</p>
            <p>Pulsa el siguiente enlace para confirmar y añadir el cliente:</p>
            <p><a href='" . htmlspecialchars($enlaceConfirmacion) . "'>Confirmar registro de cliente</a></p>
        ",
    ]);

    header("Location: ../mainAdmin.php?mensaje=" . urlencode("Correo de confirmación enviado. Revisa tu correo para completar el alta."));
    exit;
} catch (Exception $e) {
    header("Location: ../forms/formCreateCliente.php?error=" . urlencode("Error al enviar el correo: " . $e->getMessage()));
    exit;
}


