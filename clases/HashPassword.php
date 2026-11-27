<?php
/**
 * HashPassword – implementa la interfaz IHash usando bcrypt.
 */
require_once __DIR__ . '/IHash.php';

class HashPassword implements IHash
{
    private $opciones;

    public function __construct(int $costo = 12)
    {
        $this->opciones = ['cost' => $costo];
    }

    public function generarHash(string $clave): string
    {
        return password_hash($clave, PASSWORD_BCRYPT, $this->opciones);
    }

    public function validarHash(string $clave, string $hash): bool
    {
        return password_verify($clave, $hash);
    }
}
