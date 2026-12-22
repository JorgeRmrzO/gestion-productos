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

    public function editar(): void
    {
        $producto = $this->obtenerProducto();

        $this->mostrarFormulario('Editar producto', "actualizar&id={$producto->getId()}", [
            'nombre' => $producto->getNombre(),
            'descripcion' => $producto->getDescripcion() ?? '',
            'precio' => $producto->getPrecio(),
            'stock' => (string) $producto->getStock(),
        ]);
    }

    public function actualizar(): void
    {
        $id = $this->obtenerProducto()->getId();
        $datos = $this->datosEnviados();

        try {
            $producto = new Producto($datos['nombre'], $datos['precio'], $datos['stock'], $datos['descripcion'], $id);
        } catch (ValidacionException $e) {
            $this->mostrarFormulario('Editar producto', "actualizar&id={$id}", $datos, $e->getErrores());
            return;
        }

        $this->repositorio->actualizar($producto);
        $_SESSION['mensaje'] = 'Producto actualizado.';
        $this->redirigir('listar');
    }

    public function confirmarEliminar(): void
    {
        $this->render('productos/eliminar', [
            'titulo' => 'Eliminar producto',
            'producto' => $this->obtenerProducto(),
        ]);
    }

    public function eliminar(): void
    {
        $this->repositorio->eliminar($this->obtenerProducto()->getId());
        $_SESSION['mensaje'] = 'Producto eliminado.';
        $this->redirigir('listar');
    }

    /** Busca el producto x id desde la URL. Si no resuelve con éxito -> 404. */
    private function obtenerProducto(): Producto
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]);
        $producto = is_int($id) ? $this->repositorio->buscar($id) : null;

        return $producto ?? throw new NoEncontradoException('El producto no existe.');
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
