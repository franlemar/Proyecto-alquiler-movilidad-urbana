<?php
namespace Dwes\AlquilerMovilidad\Model;

abstract class Vehiculo implements Resumible
{

    const float IVA = 0.21;
    public bool $alquilado = false;
    private ?int $clienteId = null;

    public function __construct(
        public string $titulo,
        private int   $numero,
        private float $precio,
    )
    {
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): void
    {
        $this->numero = $numero;
    }

    public function getClienteId(): ?int
    {
        return $this->clienteId;
    }

    public function setClienteId(?int $clienteId): void
    {
        $this->clienteId = $clienteId;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function getPrecioConIVA(): float
    {
        return ($this->precio * self::IVA) + $this->precio;
    }

    public function muestraResumen(): void
    {
        echo "Producto: " . $this->titulo . "<br>" .
            "Precio sin IVA: " . $this->precio . "€ <br>" .
            "Precio con IVA: " . $this->getPrecioConIVA() . "€ <br>";
    }
}
