<?php
// =====================================================
// CONEXIÓN A LA BASE DE DATOS
// Conecta la página con la base de datos "roles" de Laragon
// (tablas usuarios y roles). La usan el login, el registro
// del portafolio y el panel de administrador.
// =====================================================

// datos para entrar a MySQL
// Ya no se escriben aquí: se leen de config.php, que NO se sube a GitHub
// (así la contraseña del servidor nunca queda en el repositorio).
// Si no existe config.php, copia config.example.php y renómbralo.
require __DIR__ . '/config.php';

$servidor   = DB_HOST;
$usuario_bd = DB_USER;
$clave_bd   = DB_PASS;
$nombre_bd  = DB_NAME;

// función para mandarle una respuesta a JavaScript
// $ok dice si todo salió bien (true) o mal (false)
// $mensaje es el texto que se le muestra al usuario
// $extra sirve para mandar más datos (por ejemplo la lista de usuarios)
if (!function_exists('responder')) {
    function responder($ok, $mensaje, $extra = [])
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array_merge(['ok' => $ok, 'mensaje' => $mensaje], $extra));
        exit;
    }
}

// sirve para que, si MySQL tiene un error, lo podamos atrapar con try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexion = new mysqli($servidor, $usuario_bd, $clave_bd, $nombre_bd);
    $conexion->set_charset('utf8mb4');   // para que se guarden bien los acentos y la ñ
} catch (mysqli_sql_exception $e) {
    error_log('Error de conexión: ' . $e->getMessage());

    // las páginas HTML (index.php) definen CONEXION_HTML para seguir cargando sin base de datos
    // los archivos que contestan a JavaScript mandan el error en JSON
    if (defined('CONEXION_HTML')) {
        $conexion = null;
    } else {
        responder(false, 'No se pudo conectar a la base de datos.');
    }
}
