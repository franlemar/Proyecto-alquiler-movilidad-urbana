<?php

namespace Dwes\AlquilerMovilidad\Data;

use Dwes\AlquilerMovilidad\Model\Cliente;

require_once __DIR__ . '/config.php';

class ClienteDataAccess
{

    public function __construct(
        private Database $db = new Database(DSN, USER, PASSWORD)
    )
    {
    }

    private function crearClienteDesdeConsulta(array $fila): Cliente
    {
        return new Cliente(
            $fila['nombre'],
            (int)$fila['id'],
            $fila['user'],
            $fila['password'],
            (int)$fila['max_alquiler_concurrente'],
            (int)$fila['num_vehiculos_alquilados']
        );
    }

    public function getAllClientes(): array
    {
        $sql = 'SELECT * FROM cliente';
        $resultado = $this->db->executeQuery($sql);

        $clientes = [];
        foreach ($resultado as $cliente) {
            $clientes[] = $this->crearClienteDesdeConsulta($cliente);
        }

        return $clientes;
    }

    public function getClientePorId(int $id): ?Cliente
    {
        $sql = 'SELECT * FROM cliente WHERE id = :id';
        $resultado = $this->db->executeQuery($sql, [':id' => $id]);

        if (empty($resultado)) {
            return null;
        }

        return $this->crearClienteDesdeConsulta($resultado[0]);
    }

    public function getClientePorUser(string $user): ?Cliente
    {
        $sql = 'SELECT * FROM cliente WHERE user = :user';
        $resultado = $this->db->executeQuery($sql, [':user' => $user]);

        if (empty($resultado)) {
            return null;
        }

        return $this->crearClienteDesdeConsulta($resultado[0]);
    }

    public function insertarCliente(Cliente $cliente): bool
    {
        $sql = 'INSERT INTO cliente (nombre, user, password, max_alquiler_concurrente, num_vehiculos_alquilados)
            VALUES (:nombre, :user, :password, :maxAlquiler, :numAlquilados)';

        $filasAfectadas = $this->db->executeUpdate($sql, [
            ':nombre' => $cliente->getNombre(),
            ':user' => $cliente->getUser(),
            ':password' => $cliente->getPassword(),
            ':maxAlquiler' => $cliente->getMaxAlquilerConcurrente(),
            ':numAlquilados' => $cliente->getNumVehiculosAlquilados(),
        ]);

        if ($filasAfectadas > 0) {
            $cliente->setNumero($this->db->getUltimoIdInsertado());
            return true;
        }

        return false;
    }

    public function updateCliente(Cliente $cliente): bool
    {
        $sql = 'UPDATE cliente SET nombre = :nombre, user = :user, password = :password,
                max_alquiler_concurrente = :maxAlquiler, num_vehiculos_alquilados = :numAlquilados
               WHERE id = :id';

        $filasAfectadas = $this->db->executeUpdate($sql, [
            ':nombre' => $cliente->getNombre(),
            ':user' => $cliente->getUser(),
            ':password' => $cliente->getPassword(),
            ':maxAlquiler' => $cliente->getMaxAlquilerConcurrente(),
            ':numAlquilados' => $cliente->getNumVehiculosAlquilados(),
            ':id' => $cliente->getNumero(),
        ]);

        return $filasAfectadas >= 0;
    }

    public function deleteCliente(int $id): bool
    {
        $sql = 'DELETE FROM cliente WHERE id = :id';
        $filasAfectadas = $this->db->executeUpdate($sql, [':id' => $id]);

        return $filasAfectadas > 0;
    }
}
