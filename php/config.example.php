<?php
// =====================================================
// EJEMPLO DE CONFIGURACIÓN (este sí va en GitHub)
// Copia este archivo como config.php y pon tus datos reales.
// config.php está en .gitignore para no publicar contraseñas.
// =====================================================

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$enLocal = in_array(explode(':', $host)[0], ['localhost', '127.0.0.1'], true);

if ($enLocal) {
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'roles');
} else {
    define('DB_HOST', 'sqlXXX.infinityfree.com');
    define('DB_USER', 'if0_XXXXXXXX');
    define('DB_PASS', 'contraseña_aqui');
    define('DB_NAME', 'if0_XXXXXXXX_roles');
}
