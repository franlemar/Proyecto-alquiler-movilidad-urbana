<?php

namespace Dwes\AlquilerMovilidad\Model;

use Dwes\AlquilerMovilidad\Model\Exceptions\AlquilerMovilidadException;
use Dwes\AlquilerMovilidad\Model\Exceptions\CupoSuperadoException;
use Dwes\AlquilerMovilidad\Model\Exceptions\VehiculoYaAlquiladoException;

use Dwes\AlquilerMovilidad\Util\LogFactory;
use Psr\Log\LoggerInterface;

class Cliente
{
    private LoggerInterface $log;

    public function __construct(
        private string $nombre,
        private int    $numero,
        private string $user,
        private string $password,
        private int    $maxAlquilerConcurrente = 3,
        private int    $numVehiculosAlquilados = 0,
        private array  $vehiculosAlquilados = []
    )
    {
        $this->log = LogFactory::getLogger();
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre):void{
        $this->nombre = $nombre;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $num)
    {
        $this->numero = $num;
    }

    public function getNumVehiculosAlquilados(): int
    {
        return $this->numVehiculosAlquilados;
    }

    public function setNumVehiculosAlquilados(int $numVehiculosAlquilados): void
    {
        $this->numVehiculosAlquilados = $numVehiculosAlquilados;
    }

    public function getUser(): string
    {
        return $this->user;
    }

    public function setUser(string $user): void
    {
        $this->user = $user;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getAlquileres(): array
    {
        return $this->vehiculosAlquilados;
    }

    public function getMaxAlquilerConcurrente(): int
    {
        return $this->maxAlquilerConcurrente;
    }

    public function setMaxAlquilerConcurrente(int $maxAlquilerConcurrente): void
    {
        $this->maxAlquilerConcurrente = $maxAlquilerConcurrente;
    }

    public function getVehiculosAlquilados(): array
    {
        return $this->vehiculosAlquilados;
    }

    public function setVehiculosAlquilados(array $vehiculosAlquilados): void
    {
        $this->vehiculosAlquilados = $vehiculosAlquilados;
    }



    public function tieneAlquilado(Vehiculo $v): bool
    {
//        foreach ($this->vehiculosAlquilados as $vehiculo) {
//            if ($vehiculo === $v) {
//                return true;
//            }
//        }
//        return false;

        return in_array($v, $this->vehiculosAlquilados, true);
    }

    public function alquilar(Vehiculo $v): self
    {
        if ($v->alquilado) {
            $this->log->warning("El cliente " . $this->nombre . " ya tiene este vehículo alquilado");
            throw new VehiculoYaAlquiladoException("El cliente " . $this->nombre . " ya tiene este vehículo alquilado");
        }

        if (count($this->vehiculosAlquilados) >= $this->maxAlquilerConcurrente) {
            $this->log->warning("El cliente " . $this->nombre . " ha superado el máx. de vehículos alquilados permitidos");
            throw new CupoSuperadoException("El cliente " . $this->nombre . " ha superado el máximo de vehículos alquilados permitidos");
        }

        $v->alquilado = true;
        $this->vehiculosAlquilados[] = $v;
        $this->numVehiculosAlquilados++;
        $this->log->info("Se ha realizado el alquiler del vehículo correctamente. Se almacenará dicho alquiler en el historial del cliente: " . $this->nombre);

        return $this;
    }

    public function devolver(int $numVehiculo): self
    {
        foreach ($this->vehiculosAlquilados as $indice => $vehiculo) {
            if ($vehiculo->getNumero() === $numVehiculo) {
                //Unset en este caso dejaría el hueco vacío en un array secuencial. Mejor Splice()
                $vehiculo->alquilado = false;
                array_splice($this->vehiculosAlquilados, $indice, 1);
                $this->numVehiculosAlquilados--;

                $this->log->info("El vehículo con número " . $numVehiculo . " se ha devuelto correctamente");
                return $this;
            }
        }
        $this->log->warning("No se ha podido devolver el vehículo con número " . $numVehiculo);
        throw new AlquilerMovilidadException("No se ha podido devolver el vehículo con número " . $numVehiculo);
    }

    public function listaAlquileres(): void
    {
        $this->log->info("Este cliente tiene actualmente " . count($this->vehiculosAlquilados) . " vehículos alquilados");
        $this->log->info("A continuación, se muestra un resumen de cada vehículo alquilado");

        foreach ($this->vehiculosAlquilados as $vehiculo) {
            $vehiculo->muestraResumen();
        }
    }

    public function muestraResumen(): void
    {
        echo "<p>Nombre del cliente: " . $this->nombre . "</p>" .
            "<p>Usuario del cliente: " . $this->user . "</p>" .
            "<p>Cantidad de vehículos alquilados: " . count($this->vehiculosAlquilados) . "</p>";
    }

}
