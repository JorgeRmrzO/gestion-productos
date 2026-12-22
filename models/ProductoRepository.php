<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;

class ProductoRepository
{
    private const COLUMNAS = 'Id, Nombre, Descripcion, Precio, Stock, FechaRegistro';

    public function __construct(private Database $database)
    {
    }

    /** @return Producto[] */
    public function listar(): array
    {
        $query = $this->database->conexion()->prepare(
            'SELECT ' . self::COLUMNAS . ' FROM Productos ORDER BY Id DESC'
        );
        $query->execute();

        return array_map($this->desdeFila(...), $query->fetchAll());
    }

    public function buscar(int $id): ?Producto
    {
        $query = $this->database->conexion()->prepare(
            'SELECT ' . self::COLUMNAS . ' FROM Productos WHERE Id = ?'
        );
        $query->execute([$id]);
        $fila = $query->fetch();

        return $fila === false ? null : $this->desdeFila($fila);
    }

    /** Devuelve el id que asignó la base de datos. */
    public function crear(Producto $producto): int
    {
        $query = $this->database->conexion()->prepare(
            'INSERT INTO Productos (Nombre, Descripcion, Precio, Stock)
             OUTPUT INSERTED.Id
             VALUES (?, ?, ?, ?)'
        );
        $query->execute([
            $producto->getNombre(),
            $producto->getDescripcion(),
            $producto->getPrecio(),
            $producto->getStock(),
        ]);

        return (int) $query->fetchColumn();
    }

    public function actualizar(Producto $producto): bool
    {
        $query = $this->database->conexion()->prepare(
            'UPDATE Productos
             SET Nombre = ?, Descripcion = ?, Precio = ?, Stock = ?
             WHERE Id = ?'
        );
        $query->execute([
            $producto->getNombre(),
            $producto->getDescripcion(),
            $producto->getPrecio(),
            $producto->getStock(),
            $producto->getId(),
        ]);

        return $query->rowCount() > 0;
    }

    public function eliminar(int $id): bool
    {
        $query = $this->database->conexion()->prepare('DELETE FROM Productos WHERE Id = ?');
        $query->execute([$id]);

        return $query->rowCount() > 0;
    }

    private function desdeFila(array $fila): Producto
    {
        return new Producto(
            $fila['Nombre'],
            (string) $fila['Precio'],
            (string) $fila['Stock'],
            $fila['Descripcion'],
            (int) $fila['Id'],
            $fila['FechaRegistro']
        );
    }
}
