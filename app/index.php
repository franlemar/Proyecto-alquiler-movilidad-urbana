<?php ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Alquiler movilidad urbana</title>
</head>
<body>
    <form action="login.php" method="post">
        <fieldset>
            <legend>Acceso a programa</legend>
            <p><?= $_GET['error'] ?? '' ?></p>

            <label for="user">Usuario</label>
            <p><input type="text" name="user" id="user"/></p>

            <label for="password">Contraseña</label>
            <p><input type="password" name="password" id="password"></p>

            <button type="submit" name="enviar" value="enviar">Iniciar sesión</button>
        </fieldset>
    </form>
</body>
</html>
