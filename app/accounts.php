<?php

$users = [
    "admin" => ["password" => "admin", "rol" => "admin"],
    "usuario" => ["password" => "usuario", "rol" => "cliente"]
];

function validaCuenta(array $users, string $userForm, string $passwordForm):bool{
    foreach ($users as $user => $datos){
        if($user === $userForm && $datos['password'] === $passwordForm){
            return true;
        }
    }
    return false;
}


function buscaCliente(array $clientes, string $userForm, string $passwordForm): ?array{
    foreach ($clientes as $cliente) {
        if($cliente['user'] === $userForm && $cliente['password'] === $passwordForm){
            return $cliente;
        }
    }
    return null;
}
