<?php
declare(strict_types=1);

namespace App\Controllers;

class ErrorController extends Controller
{
    public function mostrar(int $estado, string $mensaje): void
    {
        $this->render('error', ['titulo' => "Error {$estado}", 'mensaje' => $mensaje], $estado);
    }
}
