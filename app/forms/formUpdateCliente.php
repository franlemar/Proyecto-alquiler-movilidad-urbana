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

$urlAtras = $esAdmin ? '../mainAdmin.php' : '../mainCliente.php';
$id = $esAdmin ? (int) ($_GET['id'] ?? 0) : (int) $_SESSION['cliente_id'];

try {
    $clienteDAO = new ClienteDataAccess();
    $clienteModificar = $clienteDAO->getClientePorId($id);

} catch (PDOException $e) {
    header("Location: " . $urlAtras . "?mensaje=" . urlencode("Error al cargar el cliente desde la base de datos."));
    exit;
}

if ($clienteModificar === null) {
    header("Location: " . $urlAtras);
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Modificar cliente</title>
</head>
<body>
<form action="../accions/updateCliente.php" method="post">
    <h1>Formulario para modificar datos de cliente</h1>
    <p><?= htmlspecialchars($_GET['error'] ?? '') ?></p>

    <label for="nombre">Nombre:</label>
    <p><input type="text" name="nombre" id="nombre" value="<?= htmlspecialchars($clienteModificar->getNombre()) ?>" required/></p>

    <label for="username">Usuario:</label>
    <p><input type="text" name="username" id="username" value="<?= htmlspecialchars($clienteModificar->getUser()) ?>" required/></p>

    <label for="password">Contraseña:</label>
    <p><input type="password" name="password" id="password" placeholder="Si lo dejas vacio se mantiene la actual"/></p>

    <?php
    if ($esAdmin) {
        echo "<input type='hidden' name='id' value='" . $clienteModificar->getNumero() . "'>";

        echo "<label for='maxAlquileresConcurrentes'>Nº máx de alquileres a la vez (mín: 1 - max: 3):</label>";
        echo "<p><input type='number' name='maxAlquileresConcurrentes' id='maxAlquileresConcurrentes' " .
                "value='" . $clienteModificar->getMaxAlquilerConcurrente() . "' min='1' max='3' /></p>";
    }
    ?>

    <button type="submit" name="modificarCliente" value="modificarCliente">Modificar datos cliente</button>

</form>

<p><a href="<?= $urlAtras ?>">Volver atrás</a></p>
</body>
</html>

