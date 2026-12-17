<?php

namespace Dwes\AlquilerMovilidad\Model;

class BicicletaElectrica extends Vehiculo
{
    public function __construct(
        string         $titulo,
        int            $numero,
        float          $precio,
        private int    $marchas,
        private string $tipo
    )
    {
        parent::__construct($titulo, $numero, $precio);
    }

    public function getMarchas(): int
    {
        return $this->marchas;
    }

    public function setMarchas(int $marchas): void
    {
        $this->marchas = $marchas;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): void
    {
        $this->tipo = $tipo;
    }


    public function muestraResumen(): void
    {
        parent::muestraResumen();
        echo "Marchas: " . $this->marchas . "<br>" .
            "Tipo: " . $this->tipo . "<br>";

    }
}
