<?php
declare(strict_types=1);

namespace App\Config;

use App\Controllers\NoEncontradoException;

class Router
{
    /** @var array<string, array<string, callable>> */
    private array $rutas = [];

    public function agregar(string $metodo, string $accion, callable $destino): void
    {
        $this->rutas[$metodo][$accion] = $destino;
    }

    public function despachar(string $metodo, string $accion): void
    {
        $destino = $this->rutas[$metodo][$accion] ?? null;
        if ($destino === null) {
            throw new NoEncontradoException('La página no existe.');
        }

        $destino();
    }
}
