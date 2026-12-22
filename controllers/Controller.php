<?php
declare(strict_types=1);

namespace App\Controllers;

abstract class Controller
{
    /** Genera una vista y la inserta en la plantilla general. */
    protected function render(string $vista, array $datos = [], int $estado = 200): void
    {
        $carpeta = dirname(__DIR__) . '/views/';
        $e = static fn (mixed $valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
        extract($datos, EXTR_SKIP);

        ob_start();
        try {
            require $carpeta . $vista . '.php';
        } finally {
            $contenido = ob_get_clean();
        }

        http_response_code($estado);
        require $carpeta . 'layout.php';
    }

    protected function redirigir(string $accion): never
    {
        header('Location: index.php?accion=' . urlencode($accion), true, 303);
        exit;
    }
}
