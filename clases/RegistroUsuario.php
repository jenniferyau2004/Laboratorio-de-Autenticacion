<?php
/**
 * RegistroUsuario – clase del formulario de registro.
 * Cada método tiene una sola responsabilidad:
 *   recibirDatos() -> sanitiza lo que llega del formulario
 *   validar()      -> revisa reglas (requeridos, email, contraseñas, duplicados)
 *   existeUsuario() / existeCorreo() -> evitan duplicados
 *   generarSecreto2FA() -> crea el secreto de Google Authenticator
 *   guardar()      -> inserta el registro con consulta preparada
 */
require_once __DIR__ . '/SanitizarEntrada.php';
require_once __DIR__ . '/IHash.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

class RegistroUsuario
{
    private $pdo;
    private $hash;              // objeto que implementa IHash
    private $datos   = ['Nombre' => '', 'Apellido' => '', 'Sexo' => '', 'Usuario' => '', 'correo' => ''];
    private $clave   = '';
    private $confirma = '';
    private $errores = [];

    public function __construct(PDO $pdo, IHash $hash)
    {
        $this->pdo  = $pdo;
        $this->hash = $hash;
    }

    /** Recibe y sanitiza los datos del formulario */
    public function recibirDatos(array $post): void
    {
        $this->datos['Nombre']   = SanitizarEntrada::limpiarNombre($post['nombre'] ?? '');
        $this->datos['Apellido'] = SanitizarEntrada::limpiarNombre($post['apellido'] ?? '');
        $this->datos['Sexo']     = SanitizarEntrada::limpiarSexo($post['sexo'] ?? '');
        $this->datos['Usuario']  = SanitizarEntrada::limpiarUsuario($post['usuario'] ?? '');
        $this->datos['correo']   = SanitizarEntrada::limpiarCorreo($post['correo'] ?? '');
        // La contraseña no se sanitiza (se va a hashear), solo se valida
        $this->clave    = (string)($post['contrasena'] ?? '');
        $this->confirma = (string)($post['confirmar'] ?? '');
    }

    /** Aplica todas las validaciones; devuelve true si no hay errores */
    public function validar(): bool
    {
        $this->errores = [];
        $this->validarNombres();
        $this->validarUsuario();
        $this->validarCorreo();
        $this->validarSexo();
        $this->validarClave();
        return empty($this->errores);
    }

    private function validarNombres(): void
    {
        foreach (['Nombre', 'Apellido'] as $campo) {
            if (!preg_match("/^[\\p{L}' ]{2,60}$/u", $this->datos[$campo])) {
                $this->errores[strtolower($campo)] = "El $campo debe tener solo letras (2 a 60 caracteres).";
            }
        }
    }

    private function validarUsuario(): void
    {
        if (!preg_match('/^[a-z0-9_]{4,30}$/', $this->datos['Usuario'])) {
            $this->errores['usuario'] = 'El usuario debe tener de 4 a 30 caracteres (letras, números o _).';
        } elseif ($this->existeUsuario($this->datos['Usuario'])) {
            $this->errores['usuario'] = 'Ese nombre de usuario ya está registrado.';
        }
    }

    private function validarCorreo(): void
    {
        if (!filter_var($this->datos['correo'], FILTER_VALIDATE_EMAIL) || strlen($this->datos['correo']) > 120) {
            $this->errores['correo'] = 'El correo electrónico no es válido.';
        } elseif ($this->existeCorreo($this->datos['correo'])) {
            $this->errores['correo'] = 'Ese correo ya está registrado.';
        }
    }

    private function validarSexo(): void
    {
        if ($this->datos['Sexo'] === '') {
            $this->errores['sexo'] = 'Seleccione el sexo (M o F).';
        }
    }

    private function validarClave(): void
    {
        if (strlen($this->clave) < 8 || !preg_match('/[A-Za-z]/', $this->clave) || !preg_match('/[0-9]/', $this->clave)) {
            $this->errores['contrasena'] = 'La contraseña debe tener al menos 8 caracteres, con letras y números.';
        } elseif ($this->clave !== $this->confirma) {
            $this->errores['confirmar'] = 'Las contraseñas no coinciden.';
        }
    }

    /** ¿Ya existe ese nombre de usuario? */
    public function existeUsuario(string $usuario): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM usuarios_1 WHERE Usuario = :u');
        $stmt->execute([':u' => $usuario]);
        return (bool)$stmt->fetchColumn();
    }

    /** ¿Ya existe ese correo? */
    public function existeCorreo(string $correo): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM usuarios_1 WHERE correo = :c');
        $stmt->execute([':c' => $correo]);
        return (bool)$stmt->fetchColumn();
    }

    /** Genera el secreto 2FA: el correo queda vinculado a Google Authenticator desde el registro */
    private function generarSecreto2FA(): string
    {
        $g = new GoogleAuthenticator();
        return SanitizarEntrada::limpiarSecreto($g->generateSecret());
    }

    /** Inserta el usuario (consulta preparada). Devuelve el id nuevo */
    public function guardar(): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO usuarios_1 (Nombre, Apellido, Sexo, Usuario, correo, HashMagic, secret_2fa)
             VALUES (:nombre, :apellido, :sexo, :usuario, :correo, :hash, :secreto)'
        );
        $stmt->execute([
            ':nombre'   => $this->datos['Nombre'],
            ':apellido' => $this->datos['Apellido'],
            ':sexo'     => $this->datos['Sexo'],
            ':usuario'  => $this->datos['Usuario'],
            ':correo'   => $this->datos['correo'],
            ':hash'     => $this->hash->generarHash($this->clave),
            ':secreto'  => $this->generarSecreto2FA(),
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function getErrores(): array { return $this->errores; }
    public function getDatos(): array   { return $this->datos; }
}
