<?php
/*
 * privilegios.php – Muestra en pantalla los privilegios de los usuarios MySQL
 * creados para el sistema (no se usa el superusuario root) y el comando que los muestra.
 * Cada usuario se conecta con sus propias credenciales y consulta SHOW GRANTS FOR CURRENT_USER().
 */
include("../comunes/bloque_Seguridad.php");
require_once __DIR__ . '/../clases/SanitizarEntrada.php';

$usuariosBD = [
    ['usuario' => 'usuario_2fa',  'clave' => '123456',      'uso' => 'Aplicación (login, registro, 2FA)'],
    ['usuario' => 'consulta_2fa', 'clave' => 'consulta123', 'uso' => 'Consultas y reportes (solo lectura)'],
];

$resultados = [];
foreach ($usuariosBD as $u) {
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=parcial_2fa;charset=utf8mb4", $u['usuario'], $u['clave'],
                       [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $permisos = $pdo->query("SHOW GRANTS FOR CURRENT_USER()")->fetchAll(PDO::FETCH_COLUMN);
        $resultados[] = $u + ['permisos' => $permisos, 'error' => null];
    } catch (PDOException $e) {
        $resultados[] = $u + ['permisos' => [], 'error' => 'No se pudo conectar con este usuario.'];
    }
}
$h = fn($t) => SanitizarEntrada::escaparHTML($t);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Estilos/auth.css">
    <title>Privilegios de usuarios MySQL</title>
    <style>
        .caja { max-width: 820px; }
        .usuario-bd { border: 1px solid #e5e7eb; border-radius: 10px; padding: 14px 16px; margin-top: 16px; }
        .usuario-bd h3 { margin: 0 0 4px; color: #07577a; font-size: 1.05rem; }
        .usuario-bd p { margin: 0 0 10px; font-size: .85rem; color: #6b7280; }
        pre { background: #0b2235; color: #a5f3fc; padding: 12px 14px; border-radius: 8px; font-size: .82rem;
              white-space: pre-wrap; word-break: break-word; margin: 0 0 6px; }
        .etiqueta { display: inline-block; font-size: .72rem; font-weight: 700; letter-spacing: .05em;
                    text-transform: uppercase; color: #6b7280; margin: 6px 0 4px; }
    </style>
</head>
<body>
<div class="caja">
    <div class="logo">🗄️</div>
    <h1>Usuarios MySQL con privilegios mínimos</h1>
    <p class="sub">El sistema no usa el superusuario <strong>root</strong>. Cada usuario tiene solo los permisos que necesita.</p>

    <span class="etiqueta">Comando para ver los privilegios concedidos</span>
    <pre>SHOW GRANTS FOR 'usuario_2fa'@'localhost';
SHOW GRANTS FOR 'consulta_2fa'@'localhost';

-- o, conectado con el propio usuario:
SHOW GRANTS FOR CURRENT_USER();</pre>

    <?php foreach ($resultados as $r): ?>
        <div class="usuario-bd">
            <h3>👤 <?= $h($r['usuario']) ?>@localhost</h3>
            <p><?= $h($r['uso']) ?></p>
            <?php if ($r['error']): ?>
                <div class="alerta error"><?= $h($r['error']) ?></div>
            <?php else: ?>
                <span class="etiqueta">Resultado de SHOW GRANTS</span>
                <pre><?php foreach ($r['permisos'] as $p) echo $h($p) . "\n"; ?></pre>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <span class="etiqueta" style="margin-top:16px">Comandos usados para crearlos (bd/parcial_2fa.sql)</span>
    <pre>CREATE USER 'usuario_2fa'@'localhost' IDENTIFIED BY '******';
GRANT SELECT, INSERT, UPDATE ON parcial_2fa.* TO 'usuario_2fa'@'localhost';

CREATE USER 'consulta_2fa'@'localhost' IDENTIFIED BY '******';
GRANT SELECT ON parcial_2fa.* TO 'consulta_2fa'@'localhost';</pre>

    <a class="btn" href="PanelControl.php">← Volver al Panel</a>
</div>
</body>
</html>
