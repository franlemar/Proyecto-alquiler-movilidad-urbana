<?php

namespace Dwes\AlquilerMovilidad\Model;

class Patinete extends Vehiculo
{
    public function __construct(
        string      $titulo,
        int         $numero,
        float       $precio,
        private int $autonomiaKm,
        private int $velocidadMaxkMh = 0
    )
    {
        parent::__construct($titulo, $numero, $precio);
    }

    public function getAutonomiaKm(): int
    {
        return $this->autonomiaKm;
    }

    public function setAutonomiaKm(int $autonomiaKm): void
    {
        $this->autonomiaKm = $autonomiaKm;
    }

    public function getVelocidadMaxkMh(): int
    {
        return $this->velocidadMaxkMh;
    }

    public function setVelocidadMaxkMh(int $velocidadMaxkMh): void
    {
        $this->velocidadMaxkMh = $velocidadMaxkMh;
    }



    public function muestraResumen(): void
    {
        parent::muestraResumen();
        echo "Autonomía en Km: " . $this->autonomiaKm . "km <br>" .
            "Velocidad máx. en km/h: " . $this->velocidadMaxkMh . "km/h <br>";

    }


}
