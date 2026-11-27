
<?php

require_once __DIR__ . '/conexion.php';

// Guardar el secreto 2FA en MySQL
function guardarSecretEnBaseDeDatos($usuario_id, $secret) {

    global $conexion;

    $sql = "UPDATE usuarios
            SET secret_2fa = :secret
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);

    return $stmt->execute([
        ':secret' => $secret,
        ':id' => $usuario_id
    ]);
}

// Obtener el secreto 2FA de MySQL
function obtenerSecretDesdeBaseDeDatos($usuario_id) {

    global $conexion;

    $sql = "SELECT secret_2fa
            FROM usuarios
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([':id' => $usuario_id]);

    return $stmt->fetchColumn();
}
?>
