<?php

namespace Dwes\AlquilerMovilidad\Util;

use Dwes\AlquilerMovilidad\Model\BicicletaElectrica;
use Dwes\AlquilerMovilidad\Model\CocheElectrico;
use Dwes\AlquilerMovilidad\Model\Patinete;
use Dwes\AlquilerMovilidad\Model\Vehiculo;

class VehiculoHelper
{
    public static function obtenerInfo(Vehiculo $vehiculo): array
    {
        switch (true) {
            case $vehiculo instanceof CocheElectrico:
                return [
                    'categoria' => 'CocheElectrico',
                    'detalle'   => $vehiculo->getMarcaModelo() . " (" . $vehiculo->getPlazasMin() . "-" . $vehiculo->getPlazasMax() . " plazas)",
                ];

            case $vehiculo instanceof BicicletaElectrica:
                return [
                    'categoria' => 'BicicletaElectrica',
                    'detalle'   => $vehiculo->getMarchas() . " marchas, tipo " . $vehiculo->getTipo(),
                ];

            case $vehiculo instanceof Patinete:
                return [
                    'categoria' => 'Patinete',
                    'detalle'   => "Autonomía: " . $vehiculo->getAutonomiaKm() . " km, vel. máx.: " . $vehiculo->getVelocidadMaxkMh() . " km/h",
                ];

            default:
                return [
                    'categoria' => 'Vehiculo',
                    'detalle'   => '',
                ];
        }
    }
}
