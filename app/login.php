<?php

include_once "accounts.php";

if (isset($_POST['enviar'])) {
    $user = $_POST['user'];
    $password = $_POST['password'];

    if (empty($user) || empty($password)) {
        header("Location: index.php?error=ERROR: Algun campo esta vacio");
        exit;

    } else {
        if (validaCuenta($users, $user, $password)) {
            session_start();

            $_SESSION['user'] = $user;
            $_SESSION['rol'] = $users[$user]['rol'];

            if ($_SESSION['rol'] === 'admin') {
                $_SESSION['clientes'] = [
                    1 => [
                        'nombre' => 'Amancio Ortega',
                        'id' => 1,
                        'user' => 'aortega',
                        'password' => 'aortega',
                        'maxAlquilerConcurrente' => 3,
                        'numVehiculosAlquilados' => 0,
                        'vehiculosAlquilados' => [],
                    ],
                    2 => [
                        'nombre' => 'Pablo Picasso',
                        'id' => 2,
                        'user' => 'ppicasso',
                        'password' => 'ppicasso',
                        'maxAlquilerConcurrente' => 2,
                        'numVehiculosAlquilados' => 0,
                        'vehiculosAlquilados' => [],
                    ],
                ];

                $_SESSION['vehiculos'] = [
                    1 => [
                        'categoria' => 'CocheElectrico',
                        'id' => 1,
                        'titulo' => 'Tesla Model 3',
                        'precio' => 19.99,
                        'alquilado' => false,
                        'marcaModelo' => 'Tesla Model 3',
                        'plazasMin' => 5,
                        'plazasMax' => 5,
                    ],
                    2 => [
                        'categoria' => 'CocheElectrico',
                        'id' => 2,
                        'titulo' => 'Nissan Leaf',
                        'precio' => 49.99,
                        'alquilado' => false,
                        'marcaModelo' => 'Nissan Leaf',
                        'plazasMin' => 5,
                        'plazasMax' => 5,
                    ],
                    3 => [
                        'categoria' => 'BicicletaElectrica',
                        'id' => 3,
                        'titulo' => 'Orbea Vibe',
                        'precio' => 4.5,
                        'alquilado' => false,
                        'marchas' => 3,
                        'tipo' => 'Urbana',
                    ],
                    4 => [
                        'categoria' => 'BicicletaElectrica',
                        'id' => 4,
                        'titulo' => 'Specialized Turbo',
                        'precio' => 4.5,
                        'alquilado' => false,
                        'marchas' => 7,
                        'tipo' => 'Mixta',
                    ],
                    5 => [
                        'categoria' => 'Patinete',
                        'id' => 5,
                        'titulo' => 'Ninebot Max',
                        'precio' => 3.0,
                        'alquilado' => false,
                        'autonomiaKm' => 65,
                        'velocidadMaxkMh' => 0,
                    ],
                    6 => [
                        'categoria' => 'Patinete',
                        'id' => 6,
                        'titulo' => 'Xiaomi Pro 2',
                        'precio' => 3.5,
                        'alquilado' => false,
                        'autonomiaKm' => 45,
                        'velocidadMaxkMh' => 0,
                    ],
                ];

            }else{
                if($_SESSION['rol'] === 'cliente'){
                    header("Location: main.php");
                    exit;
                }
            }


            header("Location: mainAdmin.php");
            exit;

        } else {
            header("Location: index.php?error=ERROR: Datos incorrectos de acceso. Revise los campos");
            exit;
        }

    }

} else {
    header("Location: index.php");
    exit;
}
