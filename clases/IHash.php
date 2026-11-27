<?php
/**
 * Interfaz para generar y validar el hash de las contraseñas (POO).
 * Cualquier clase de hash del sistema debe cumplir este contrato.
 */
interface IHash
{
    /** Genera el hash de una contraseña en texto plano */
    public function generarHash(string $clave): string;

    /** Comprueba si la contraseña coincide con el hash guardado */
    public function validarHash(string $clave, string $hash): bool;
}
