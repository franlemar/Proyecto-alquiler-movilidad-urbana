<?php

namespace Dwes\AlquilerMovilidad\Model;

use Dwes\AlquilerMovilidad\Model\Exceptions\AlquilerMovilidadException;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

class AlquilerMovilidad
{

    private Logger $log;

    public function __construct(
        private string $direccion,
        /** @var Vehiculo[] */
        private array  $vehiculos = [],
        /** @var Cliente[] */
        private array  $clientes = [],
        private int    $indiceCliente = 0,

        private int    $indiceVehiculo = 0,
        private int    $numVehiculosAlquilados = 0,
        private int    $numTotalAlquileres = 0
    )
    {
        $this->log = new Logger('MovilidadLogger');
        $this->log->pushHandler(new StreamHandler(__DIR__ . '/../../logs/movilidad.log', Level::Debug));
    }

    public function getNumVehiculosAlquilados(): int
    {
        return $this->numVehiculosAlquilados;
    }

    public function getNumTotalAlquileres(): int
    {
        return $this->numTotalAlquileres;
    }

    private
    function incluirVehiculo(Vehiculo $v): void
    {
        $this->vehiculos[] = $v;
        $this->log->info('Vehículo añadido correctamente', [
            'numero' => $v->getNumero(),
            'titulo' => $v->titulo,
            'precio' => $v->getPrecio()
        ]);
    }

//    private
//    function buscaCliente(int $numCliente): Cliente|null
//    {
//        foreach ($this->clientes as $cliente) {
//            if ($cliente->getNumero() === $numCliente) {
//                return $cliente;
//            }
//        }
//        return null;
//    }

    private function buscaCliente(int $numCli): ?Cliente
    {
        return array_find($this->clientes, fn($c) => $c->getNumero() === $numCli);
    }

//    private
//    function buscaVehiculo(int $numVehiculo): Vehiculo|null
//    {
//        foreach ($this->vehiculos as $vehiculo) {
//            if ($vehiculo->getNumero() === $numVehiculo) {
//                return $vehiculo;
//            }
//        }
//        return null;
//    }

    private function buscaVehiculo(int $numVehiculo): ?Vehiculo
    {
        return array_find($this->vehiculos, fn($v) => $v->getNumero() === $numVehiculo);
    }

    public
    function incluirPatinete(
        string $titulo,
        float  $precio,
        int    $autonomiaKm): void
    {
        $this->indiceVehiculo++;
        $nuevoPatinete = new Patinete($titulo, $this->indiceVehiculo, $precio, $autonomiaKm);

        $this->incluirVehiculo($nuevoPatinete);
    }

    public
    function incluirBicicletaElectrica(
        string $titulo,
        float  $precio,
        int    $marchas,
        string $tipo): void
    {
        $this->indiceVehiculo++;
        $nuevaBicicletaElectrica = new BicicletaElectrica($titulo, $this->indiceVehiculo, $precio, $marchas, $tipo);

        $this->incluirVehiculo($nuevaBicicletaElectrica);
    }

    public
    function incluirCocheElectrico(
        string $titulo,
        float  $precio,
        string $marcaModelo,
        int    $plazasMin,
        int    $plazasMax): void
    {
        $this->indiceVehiculo++;
        $nuevoCocheElectrico = new CocheElectrico($titulo, $this->indiceVehiculo, $precio, $marcaModelo, $plazasMin, $plazasMax);

        $this->incluirVehiculo($nuevoCocheElectrico);
    }

    public
    function listarVehiculos(): void
    {
        $this->log->info('Listando vehículos', ['totalVehículos' => count($this->vehiculos)]);
//        echo "<p><strong>--- LISTA DE VEHÍCULOS ---</strong></p>";
        foreach ($this->vehiculos as $vehiculo) {
            $vehiculo->muestraResumen();
            echo "<br>";
        }
    }

    public
    function incluirCliente(
        string $nombre,
        string $user = '',
        string $password = '',
        int    $maxAlquilerConcurrente = 3): void
    {
        $this->indiceCliente++;
        $nuevoCliente = new Cliente($nombre, $this->indiceCliente, $user, $password, $maxAlquilerConcurrente);

        $this->clientes[] = $nuevoCliente;
        $this->log->info('Cliente añadido correctamente', [
            'numero' => $this->indiceCliente,
            'nombre' => $nombre,
            'user' => $user,
            'maxAlquilerConcurrente' => $maxAlquilerConcurrente
        ]);
    }

    public
    function listarClientes(): void
    {
        $this->log->info('Listando clientes', ['totalClientes' => count($this->clientes)]);
//        echo "<p><strong>--- LISTA DE CLIENTES ---</strong></p>";
        foreach ($this->clientes as $cliente) {
            $cliente->muestraResumen();
            echo "<br>";
        }
    }

    public
    function alquilarClienteVehiculo(
        int $numCliente,
        int $numVehiculo
    ): self
    {

        //Busco el cliente
        $clienteEncontrado = $this->buscaCliente($numCliente);
        if ($clienteEncontrado === null) {
            $this->log->warning("No se puede alquilar: el cliente no existe", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
            return $this;
        }

        //Busco el vehículo
        $vehiculoEncontrado = $this->buscaVehiculo($numVehiculo);
        if ($vehiculoEncontrado === null) {
            $this->log->warning("No se puede alquilar: el vehículo no existe", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
            return $this;
        }

        try {
            $clienteEncontrado->alquilar($vehiculoEncontrado);
            $this->numVehiculosAlquilados++;
            $this->numTotalAlquileres++;
        } catch (AlquilerMovilidadException $e) {
            $this->log->warning("No se ha podido realizar el alquiler", [
                'numCliente' => $numCliente,
                'numVehiculo' => $numVehiculo,
                'error' => $e->getMessage(),
            ]);
        }

        return $this;
    }

    public function devolverClienteVehiculo(int $numCliente, int $numVehiculo): self
    {
        //Busco el cliente
        $clienteEncontrado = $this->buscaCliente($numCliente);
        if ($clienteEncontrado === null) {
            $this->log->warning("No se puede devolver: el cliente no existe", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
            return $this;
        }

        //Busco el vehículo
        $vehiculoEncontrado = $this->buscaVehiculo($numVehiculo);
        if ($vehiculoEncontrado === null) {
            $this->log->warning("No se puede devolver: el vehículo no existe", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
            return $this;
        }

        try {
            $clienteEncontrado->devolver($numVehiculo);
            $this->numVehiculosAlquilados--;
        } catch (AlquilerMovilidadException $e) {
            $this->log->warning("No se ha podido realizar la devolución", [
                'numCliente' => $numCliente,
                'numVehiculo' => $numVehiculo,
                'error' => $e->getMessage(),
            ]);
        }
        return $this;
    }


    public function alquilarClienteVehiculos(int $numCliente, array $numerosVehiculos): self
    {
        //Busco el cliente
        $clienteEncontrado = $this->buscaCliente($numCliente);
        if ($clienteEncontrado === null) {
            $this->log->warning("No se puede alquilar: el cliente no existe", ['numCliente' => $numCliente, 'vehiculos' => $numerosVehiculos]);
            return $this;
        }

        //Comprobamos que los vehículos estén disponibles
        $vehiculosDisponiblesAlquiler = [];

        foreach ($numerosVehiculos as $numVehiculo) {
            $vehiculo = $this->buscaVehiculo($numVehiculo);

            if ($vehiculo === null) {
                $this->log->warning("No se puede alquilar: el vehículo no existe", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
                return $this;
            }

            if ($vehiculo->alquilado) {
                $this->log->warning("No se puede alquilar: el vehículo ya está alquilado", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
                return $this;
            }

            if (in_array($vehiculo, $vehiculosDisponiblesAlquiler, true)) {
                $this->log->warning("No se puede alquilar: vehículo repetido en la solicitud", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
                return $this;
            }

            $vehiculosDisponiblesAlquiler[] = $vehiculo;
        }

        foreach ($numerosVehiculos as $numVehiculo) {
            $this->alquilarClienteVehiculo($numCliente, $numVehiculo);
        }

        return $this;
    }

    public function devolverClienteVehiculos(int $numCliente, array $numerosVehiculos): Self
    {
        //Busco el cliente
        $clienteEncontrado = $this->buscaCliente($numCliente);
        if ($clienteEncontrado === null) {
            $this->log->warning("No se puede devolver: el cliente no existe", ['numCliente' => $numCliente, 'vehiculos' => $numerosVehiculos]);
            return $this;
        }

        //Comprobamos que los vehículos estén disponibles
        $vehiculosDevolver = [];

        foreach ($numerosVehiculos as $numVehiculo) {
            $vehiculo = $this->buscaVehiculo($numVehiculo);

            if ($vehiculo === null) {
                $this->log->warning("No se puede devolver: el vehículo no existe", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
                return $this;
            }

            if (!$clienteEncontrado->tieneAlquilado($vehiculo)) {
                $this->log->warning("No se puede devolver: el cliente no tiene alquilado este vehículo", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
                return $this;
            }

            if (in_array($vehiculo, $vehiculosDevolver, true)) {
                $this->log->warning("No se puede devolver: vehículo repetido en la solicitud", ['numCliente' => $numCliente, 'numVehiculo' => $numVehiculo]);
                return $this;
            }

            $vehiculosDevolver[] = $vehiculo;
        }

        foreach ($numerosVehiculos as $numVehiculo) {
            $this->devolverClienteVehiculo($numCliente, $numVehiculo);
        }

        return $this;
    }
}
