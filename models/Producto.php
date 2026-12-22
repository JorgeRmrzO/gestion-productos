<?php
declare(strict_types=1);

namespace App\Models;

class Producto
{
    private const MAX_NOMBRE = 100;
    private const MAX_DESCRIPCION = 255;
    private const MAX_STOCK = 2147483647;

    private string $nombre;
    private ?string $descripcion;
    private string $precio;
    private int $stock;

    /** @var array<string, string> */
    private array $errores = [];

    public function __construct(
        string $nombre,
        string $precio,
        string $stock,
        ?string $descripcion = null,
        private ?int $id = null,
        private ?string $fechaRegistro = null
    ) {
        $this->nombre = $this->validarNombre(trim($nombre));
        $this->descripcion = $this->validarDescripcion(trim($descripcion ?? ''));
        $this->precio = $this->validarPrecio(trim($precio));
        $this->stock = $this->validarStock(trim($stock));

        if ($this->errores !== []) {
            throw new ValidacionException($this->errores);
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function getPrecio(): string
    {
        return $this->precio;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getFechaRegistro(): ?string
    {
        return $this->fechaRegistro;
    }

    private function validarNombre(string $nombre): string
    {
        if ($nombre === '') {
            $this->errores['nombre'] = 'El nombre es obligatorio.';
        } elseif ($this->longitud($nombre) > self::MAX_NOMBRE) {
            $this->errores['nombre'] = 'El nombre admite máximo ' . self::MAX_NOMBRE . ' caracteres.';
        }

        return $nombre;
    }

    private function validarDescripcion(string $descripcion): ?string
    {
        if ($this->longitud($descripcion) > self::MAX_DESCRIPCION) {
            $this->errores['descripcion'] = 'La descripción admite máximo ' . self::MAX_DESCRIPCION . ' caracteres.';
        }

        return $descripcion === '' ? null : $descripcion;
    }

    private function validarPrecio(string $precio): string
    {
        if ($precio === '') {
            $this->errores['precio'] = 'El precio es obligatorio.';
        } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $precio)) {
            $this->errores['precio'] = 'Escribe un precio de 0 a 99999999.99, con máximo 2 decimales.';
        }

        return $precio;
    }

    private function validarStock(string $stock): int
    {
        $cantidad = filter_var($stock, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0, 'max_range' => self::MAX_STOCK],
        ]);

        if ($stock === '') {
            $this->errores['stock'] = 'El stock es obligatorio.';
        } elseif ($cantidad === false) {
            $this->errores['stock'] = 'Escribe un número entero de 0 a ' . self::MAX_STOCK . '.';
        }

        return (int) $cantidad;
    }

    /** Valida length de caracteres a 100 (pra compatibilidad con NVARCHAR de SQL SERVER)*/
    private function longitud(string $texto): int
    {
        return intdiv(strlen(mb_convert_encoding($texto, 'UTF-16LE', 'UTF-8')), 2);
    }
}
