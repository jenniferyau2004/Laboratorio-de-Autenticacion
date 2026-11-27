
<?php

$codigo_usuario = $_POST['codigo_2fa']; // Código ingresado por el usuario

$secret = obtenerSecretDesdeBaseDeDatos($usuario_id);

if ($g->checkCode($secret, $codigo_usuario)) {

    echo "✅ Acceso concedido";

} else {

    echo "❌ Código incorrecto";

}

?>
