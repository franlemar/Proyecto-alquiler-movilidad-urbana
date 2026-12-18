<?php

namespace Dwes\AlquilerMovilidad\Data;

use Dwes\AlquilerMovilidad\Model\BicicletaElectrica;
use Dwes\AlquilerMovilidad\Model\CocheElectrico;
use Dwes\AlquilerMovilidad\Model\Patinete;
use Dwes\AlquilerMovilidad\Model\Vehiculo;

require_once __DIR__ . '/config.php';

class VehiculoDataAccess
{
    public function __construct(
        private Database $db = new Database(DSN, USER, PASSWORD)
    )
    {
    }

    private function crearVehiculoDesdeConsulta(array $fila): Vehiculo
    {
        switch ($fila['categoria']) {
            case 'CocheElectrico':
                $vehiculo = new CocheElectrico(
                    $fila['titulo'],
                    (int)$fila['id'],
                    (float)$fila['precio'],
                    $fila['marca_modelo'],
                    (int)$fila['plazas_min'],
                    (int)$fila['plazas_max']
                );
                break;

            case 'BicicletaElectrica':
                $vehiculo = new BicicletaElectrica(
                    $fila['titulo'],
                    (int)$fila['id'],
                    (float)$fila['precio'],
                    (int)$fila['marchas'],
                    $fila['tipo']
                );
                break;

            case 'Patinete':
                $vehiculo = new Patinete(
                    $fila['titulo'],
                    (int)$fila['id'],
                    (float)$fila['precio'],
                    (int)$fila['autonomia_km'],
                    (int)$fila['velocidad_max_kmh']
                );
                break;

            default:
                throw new \InvalidArgumentException('Categoría de vehículo no válida: ' . $fila['categoria']);
        }

        $vehiculo->alquilado = (bool)$fila['alquilado'];
        $vehiculo->setClienteId($fila['cliente_id'] !== null ? (int)$fila['cliente_id'] : null);

        return $vehiculo;
    }

    private function obtenerParametrosVehiculo(Vehiculo $vehiculo): array
    {
        $params = [
            ':categoria' => '',
            ':titulo' => $vehiculo->titulo,
            ':precio' => $vehiculo->getPrecio(),
            ':alquilado' => $vehiculo->alquilado ? 1 : 0,
            ':marcaModelo' => null,
            ':plazasMin' => null,
            ':plazasMax' => null,
            ':marchas' => null,
            ':tipo' => null,
            ':autonomiaKm' => null,
            ':velocidadMaxKmh' => null,
            ':clienteId' => $vehiculo->getClienteId(),
        ];

        if ($vehiculo instanceof CocheElectrico) {
            $params[':categoria'] = 'CocheElectrico';
            $params[':marcaModelo'] = $vehiculo->getMarcaModelo();
            $params[':plazasMin'] = $vehiculo->getPlazasMin();
            $params[':plazasMax'] = $vehiculo->getPlazasMax();

        } elseif ($vehiculo instanceof BicicletaElectrica) {
            $params[':categoria'] = 'BicicletaElectrica';
            $params[':marchas'] = $vehiculo->getMarchas();
            $params[':tipo'] = $vehiculo->getTipo();

        } elseif ($vehiculo instanceof Patinete) {
            $params[':categoria'] = 'Patinete';
            $params[':autonomiaKm'] = $vehiculo->getAutonomiaKm();
            $params[':velocidadMaxKmh'] = $vehiculo->getVelocidadMaxkMh();
        }

        return $params;
    }

    public function getAllVehiculos(): array
    {
        $sql = 'SELECT * FROM vehiculos';
        $resultado = $this->db->executeQuery($sql);

        $vehiculos = [];
        foreach ($resultado as $fila) {
            $vehiculos[] = $this->crearVehiculoDesdeConsulta($fila);
        }

        return $vehiculos;
    }

    public function getVehiculoPorId(int $id): ?Vehiculo
    {
        $sql = 'SELECT * FROM vehiculos WHERE id = :id';
        $resultado = $this->db->executeQuery($sql, [':id' => $id]);

        if (empty($resultado)) {
            return null;
        }

        return $this->crearVehiculoDesdeConsulta($resultado[0]);
    }

    public function getVehiculosPorCliente(int $clienteId): array
    {
        $sql = 'SELECT * FROM vehiculos WHERE cliente_id = :clienteId';
        $resultado = $this->db->executeQuery($sql, [':clienteId' => $clienteId]);

        $vehiculos = [];
        foreach ($resultado as $fila) {
            $vehiculos[] = $this->crearVehiculoDesdeConsulta($fila);
        }

        return $vehiculos;
    }

    public function getVehiculosDisponibles(): array
    {
        $sql = 'SELECT * FROM vehiculos WHERE alquilado = 0';
        $resultado = $this->db->executeQuery($sql);

        $vehiculos = [];
        foreach ($resultado as $fila) {
            $vehiculos[] = $this->crearVehiculoDesdeConsulta($fila);
        }

        return $vehiculos;
    }

    public function insertarVehiculo(Vehiculo $vehiculo): bool
    {
        $sql = 'INSERT INTO vehiculos(categoria, titulo, precio, alquilado, marca_modelo, plazas_min, plazas_max, marchas, tipo, autonomia_km, velocidad_max_kmh, cliente_id)
                VALUES(:categoria, :titulo, :precio, :alquilado, :marcaModelo, :plazasMin, :plazasMax, :marchas, :tipo, :autonomiaKm, :velocidadMaxKmh, :clienteId)';

        $params = $this->obtenerParametrosVehiculo($vehiculo);
        $filasAfectadas = $this->db->executeUpdate($sql, $params);

        if ($filasAfectadas > 0) {
            $vehiculo->setNumero($this->db->getUltimoIdInsertado());
            return true;
        }

        return false;
    }

    public function updateVehiculo(Vehiculo $vehiculo): bool
    {
        $sql = 'UPDATE vehiculos
                SET categoria = :categoria,
                    titulo = :titulo,
                    precio = :precio,
                    alquilado = :alquilado,
                    marca_modelo = :marcaModelo,
                    plazas_min = :plazasMin,
                    plazas_max = :plazasMax,
                    marchas = :marchas,
                    tipo = :tipo,
                    autonomia_km = :autonomiaKm,
                    velocidad_max_kmh = :velocidadMaxKmh,
                    cliente_id = :clienteId
                WHERE id = :id';

        $params = $this->obtenerParametrosVehiculo($vehiculo);
        $params[':id'] = $vehiculo->getNumero();

        $filasAfectadas = $this->db->executeUpdate($sql, $params);

        return $filasAfectadas >= 0;
    }

    public function deleteVehiculo(int $id): bool
    {
        $sql = 'DELETE FROM vehiculos WHERE id = :id';
        $filasAfectadas = $this->db->executeUpdate($sql, [':id' => $id]);

        return $filasAfectadas > 0;
    }

    public function liberarVehiculosDeCliente(int $clienteId): bool
    {
        $sql = 'UPDATE vehiculos SET alquilado = 0, cliente_id = NULL WHERE cliente_id = :clienteId';
        $filasAfectadas = $this->db->executeUpdate($sql, [':clienteId' => $clienteId]);

        return $filasAfectadas >= 0;
    }
}
