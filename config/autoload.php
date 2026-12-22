<?php
declare(strict_types=1);

spl_autoload_register(function (string $clase): void {
    $partes = explode('\\', $clase);
    if (count($partes) !== 3 || $partes[0] !== 'App') {
        return;
    }
    $archivo = dirname(__DIR__) . '/' . strtolower($partes[1]) . '/' . $partes[2] . '.php';
    if (is_file($archivo)) {
        require $archivo;
    }
});
