<?PHP
// Bloque de seguridad: solo entra quien pasó usuario/contraseña Y el código 2FA
session_start();

if (
    ($_SESSION['autenticado'] ?? '') !== "SI" ||
    empty($_SESSION['2fa_verificado'])
) {
    unset($_SESSION['Usuario']);   // libera la variable de sesión registrada
    session_destroy();             // elimina la sesión actual
    header("Location: ../login.php");
    exit();
}

function nvl(&$var, $default = "") {
    /* if $var is undefined, return $default, otherwise return $var */
    return isset($var) ? $var : $default;
}
?>
