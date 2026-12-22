<?php
declare(strict_types=1);

namespace App\Config;

use PDO;
use RuntimeException;

class Database
{
    private ?PDO $pdo = null;

    public function __construct(
        private string $servidor,
        private string $base,
        private string $usuario,
        private string $clave
    ) {
    }

    public static function desdeEntorno(): self
    {
        return new self(
            self::variable('DB_SERVER'),
            self::variable('DB_NAME'),
            self::variable('DB_USER'),
            self::variable('DB_PASSWORD')
        );
    }

    /** Conecta la primera vez y después reutiliza la misma conexión. */
    public function conexion(): PDO
    {
        if ($this->pdo === null) {
            // El certificado de SQL Server en Docker es autofirmado.
            $dsn = "sqlsrv:Server={$this->servidor};Database={$this->base};TrustServerCertificate=1;LoginTimeout=5";

            $this->pdo = new PDO($dsn, $this->usuario, $this->clave, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Sin esta opción, 0.50 vuelve como .50
                PDO::SQLSRV_ATTR_FORMAT_DECIMALS => true,
            ]);
        }

        return $this->pdo;
    }

    private static function variable(string $nombre): string
    {
        $valor = getenv($nombre);
        if ($valor === false || $valor === '') {
            throw new RuntimeException("Falta la variable de entorno {$nombre}.");
        }

        return $valor;
    }
}
