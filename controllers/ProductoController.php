<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\ProductoRepository;

class ProductoController extends Controller
{
    public function __construct(private ProductoRepository $repositorio)
    {
    }

    public function listar(): void
    {
        $this->render('productos/listado', [
            'titulo' => 'Productos',
            'productos' => $this->repositorio->listar(),
        ]);
    }
}
