<?php
// =====================================================
// PASO 2 PARA CIFRAR LAS CONTRASEÑAS (se usa una sola vez)
// Recorre la tabla usuarios y, a cada contraseña que todavía
// esté en texto plano, la cambia por su hash de bcrypt.
// Las que ya están cifradas las deja como están, así que
// no pasa nada si lo abres dos veces.
//
// Antes de abrirlo corre sql/cifrar_contrasenas.sql
// (si la columna es chica, el hash se cortaría y nadie podría entrar).
// Cuando termines puedes borrar este archivo.
// =====================================================

// por seguridad, solo funciona desde la misma computadora (Laragon)
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (PHP_SAPI !== 'cli' && !in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Este script solo se puede usar desde localhost.');
}

define('CONEXION_HTML', true);   // para que, si falla la conexión, no conteste en JSON
require 'conexion.php';

header('Content-Type: text/plain; charset=utf-8');

if (!$conexion) {
    exit('No se pudo conectar a la base de datos. ¿Está encendido Laragon?');
}

// primero revisamos que la columna ya sea lo bastante grande
$col = $conexion->query("SHOW COLUMNS FROM usuarios LIKE 'contrasena'")->fetch_assoc();
if (preg_match('/varchar\((\d+)\)/i', $col['Type'], $m) && (int) $m[1] < 60) {
    exit("La columna contrasena es {$col['Type']} y el hash necesita 60 caracteres.\n"
       . "Corre primero sql/cifrar_contrasenas.sql y vuelve a abrir esta página.");
}

$usuarios = $conexion->query('SELECT id, usuario, contrasena FROM usuarios')->fetch_all(MYSQLI_ASSOC);

$actualizar = $conexion->prepare('UPDATE usuarios SET contrasena = ? WHERE id = ?');
$cifradas = 0;

foreach ($usuarios as $u) {
    // password_get_info nos dice si el texto ya es un hash conocido.
    // Si 'algo' viene vacío, quiere decir que es una contraseña normal sin cifrar
    if (password_get_info($u['contrasena'])['algo']) {
        echo "- {$u['usuario']}: ya estaba cifrada, se deja igual\n";
        continue;
    }

    $hash = password_hash($u['contrasena'], PASSWORD_DEFAULT);
    $id   = (int) $u['id'];
    $actualizar->bind_param('si', $hash, $id);
    $actualizar->execute();
    $cifradas++;

    echo "- {$u['usuario']}: cifrada\n";
}

echo "\nListo. Se cifraron $cifradas contraseña(s).\n";
echo "Los usuarios siguen entrando con la misma contraseña de siempre.\n";
echo "Ya puedes borrar este archivo.\n";
