<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Producto;
use App\Models\ProductoRepository;
use App\Models\ValidacionException;

class ProductoController extends Controller
{
    private const CAMPOS = ['nombre', 'descripcion', 'precio', 'stock'];

    public function __construct(private ProductoRepository $repositorio)
    {
    }

    public function listar(): void
    {
        $mensaje = $_SESSION['mensaje'] ?? null;
        unset($_SESSION['mensaje']);

        $this->render('productos/listado', [
            'titulo' => 'Productos',
            'productos' => $this->repositorio->listar(),
            'mensaje' => $mensaje,
        ]);
    }

    public function nuevo(): void
    {
        $this->mostrarFormulario('Nuevo producto', 'crear', array_fill_keys(self::CAMPOS, ''));
    }

    public function crear(): void
    {
        $datos = $this->datosEnviados();

        try {
            $producto = new Producto($datos['nombre'], $datos['precio'], $datos['stock'], $datos['descripcion']);
        } catch (ValidacionException $e) {
            $this->mostrarFormulario('Nuevo producto', 'crear', $datos, $e->getErrores());
            return;
        }

        $this->repositorio->crear($producto);
        $_SESSION['mensaje'] = 'Producto creado.';
        $this->redirigir('listar');
    }

    /** Con errores responde 400 pero conserva lo escrito */
    private function mostrarFormulario(string $titulo, string $accion, array $valores, array $errores = []): void
    {
        $this->render('productos/formulario', [
            'titulo' => $titulo,
            'accion' => $accion,
            'valores' => $valores,
            'errores' => $errores,
        ], $errores === [] ? 200 : 400);
    }

    private function datosEnviados(): array
    {
        $datos = [];
        foreach (self::CAMPOS as $campo) {
            $valor = $_POST[$campo] ?? '';
            $datos[$campo] = is_string($valor) ? mb_scrub($valor, 'UTF-8') : '';
        }

        return $datos;
    }
}
