<?PHP
/**
 * SanitizarEntrada – métodos estáticos para limpiar los datos de entrada.
 * Se usa en el registro, el login y al guardar el secreto 2FA.
 */
class SanitizarEntrada {

    // Quita espacios al inicio/fin y etiquetas HTML
    public static function limpiarCadena($cadena) {
        return trim(strip_tags((string)$cadena));
    }

    // Nombre y Apellido: sin etiquetas, sin espacios repetidos; conserva tildes y apóstrofes
    public static function limpiarNombre($nombre) {
        $nombre = self::limpiarCadena($nombre);
        return preg_replace('/\s+/u', ' ', $nombre);
    }

    // Usuario: solo letras, números y guion bajo, en minúsculas
    public static function limpiarUsuario($usuario) {
        $usuario = strtolower(self::limpiarCadena($usuario));
        return preg_replace('/[^a-z0-9_]/', '', $usuario);
    }

    // Correo: FILTER_SANITIZE_EMAIL y minúsculas
    public static function limpiarCorreo($correo) {
        return strtolower(filter_var(self::limpiarCadena($correo), FILTER_SANITIZE_EMAIL));
    }

    // Sexo: solo se acepta 'M' o 'F' (no se confía en lo que manda el formulario)
    public static function limpiarSexo($sexo) {
        $sexo = strtoupper(self::limpiarCadena($sexo));
        return in_array($sexo, ['M', 'F'], true) ? $sexo : '';
    }

    // Secreto 2FA: cadena base32 válida (A-Z, 2-7 y =)
    public static function limpiarSecreto($secreto) {
        $secreto = strtoupper(self::limpiarCadena($secreto));
        return preg_match('/^[A-Z2-7=]+$/', $secreto) ? $secreto : '';
    }

    // Para mostrar datos en pantalla de forma segura (evita XSS)
    public static function escaparHTML($texto) {
        return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
    }

}//SanitizarEntrada
?>
