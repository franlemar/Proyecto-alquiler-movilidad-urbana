<?php

session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../index.php?error=Acceso denegado. Inicia sesion primero");
    exit;
}

if ($_SESSION['rol'] !== 'admin') {
    header("Location: ../main.php");
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

if(isset($_SESSION['clientes'][$id])){
    unset($_SESSION['clientes'][$id]);
}

header("Location: ../mainAdmin.php");
exit;
