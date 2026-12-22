<?php
declare(strict_types=1);

namespace App\Models;

use DomainException;

class ValidacionException extends DomainException
{
    /** @param array<string, string> $errores Mensajes con el formato ['campo' => 'mensaje'] */
    public function __construct(private array $errores)
    {
        parent::__construct('Los datos del producto no son válidos.');
    }

    public function getErrores(): array
    {
        return $this->errores;
    }
}
