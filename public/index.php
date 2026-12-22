<?php
declare(strict_types=1);

use App\Config\Database;
use App\Config\Router;
use App\Controllers\ErrorController;
use App\Controllers\NoEncontradoException;
use App\Controllers\ProductoController;
use App\Models\ProductoRepository;

ini_set('display_errors', '0');
session_start();

require dirname(__DIR__) . '/config/autoload.php';

try {
    $productos = new ProductoController(new ProductoRepository(Database::desdeEntorno()));

    $router = new Router();
    $router->agregar('GET', 'listar', $productos->listar(...));
    $router->agregar('GET', 'nuevo', $productos->nuevo(...));
    $router->agregar('POST', 'crear', $productos->crear(...));
    $router->agregar('GET', 'editar', $productos->editar(...));
    $router->agregar('POST', 'actualizar', $productos->actualizar(...));
    $router->agregar('GET', 'eliminar', $productos->confirmarEliminar(...));
    $router->agregar('POST', 'eliminar', $productos->eliminar(...));

    $accion = (string) (filter_input(INPUT_GET, 'accion') ?? 'listar');
    $router->despachar($_SERVER['REQUEST_METHOD'], $accion);
} catch (NoEncontradoException $e) {
    (new ErrorController())->mostrar(404, $e->getMessage());
} catch (PDOException $e) {
    error_log((string) $e);
    (new ErrorController())->mostrar(503, 'No hay conexión con la base de datos.');
} catch (Throwable $e) {
    error_log((string) $e);
    (new ErrorController())->mostrar(500, 'Ocurrió un error inesperado. Inténtalo de nuevo.');
}
