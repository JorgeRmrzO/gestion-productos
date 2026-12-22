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

    /** Lee la configuración de las variables de entorno o, si faltan, del archivo .env. */
    public static function desdeEntorno(): self
    {
        $archivo = dirname(__DIR__) . '/.env';
        $valores = is_file($archivo) ? (parse_ini_file($archivo, false, INI_SCANNER_RAW) ?: []) : [];

        return new self(
            self::variable('DB_SERVER', $valores),
            self::variable('DB_NAME', $valores),
            self::variable('DB_USER', $valores),
            self::variable('DB_PASSWORD', $valores)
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

    private static function variable(string $nombre, array $valores): string
    {
        $valor = getenv($nombre) ?: ($valores[$nombre] ?? '');
        if ($valor === '') {
            throw new RuntimeException("Falta la variable {$nombre} en la configuración.");
        }

        return $valor;
    }
}
