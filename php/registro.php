<?php
// =====================================================
// REGISTRO DE USUARIOS
// Crea una cuenta nueva en la tabla usuarios de la base "roles".
// Recibe del formulario: nombre, usuario, contrasena y repetir.
// Las cuentas nuevas siempre son de usuario normal y activas;
// solo un administrador puede crear otros administradores.
// =====================================================

session_start();               // inicia la sesión para dejar al usuario conectado
require 'conexion.php';        // trae la conexión a la base de datos
require_once 'sesion.php';     // funciones para guardar la sesión

// este archivo solo funciona cuando se envía el formulario (método POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método no permitido.');
}

// 1) guardar lo que escribió el usuario
$nombre     = trim($_POST['nombre'] ?? '');
$usuario    = trim($_POST['usuario'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';
$repetir    = $_POST['repetir'] ?? '';

// 2) revisar que los datos estén bien antes de guardarlos
if ($nombre === '' || mb_strlen($nombre) > 100) {
    responder(false, 'Escribe tu nombre completo (máx. 100 caracteres).');
}

// el usuario solo puede tener letras, números, punto, guion y guion bajo
if (!preg_match('/^[A-Za-z0-9._-]{3,100}$/', $usuario)) {
    responder(false, 'El usuario debe tener de 3 a 100 caracteres: letras, números, punto, guion o guion bajo.');
}

if (mb_strlen($contrasena) < 6 || mb_strlen($contrasena) > 100) {
    responder(false, 'La contraseña debe tener entre 6 y 100 caracteres.');
}

if ($contrasena !== $repetir) {
    responder(false, 'Las contraseñas no coinciden.');
}

try {
    // 3) revisar que nadie más tenga ese usuario
    $consulta = $conexion->prepare('SELECT id FROM usuarios WHERE usuario = ?');
    $consulta->bind_param('s', $usuario);
    $consulta->execute();
    if ($consulta->get_result()->num_rows > 0) {
        responder(false, 'Ese usuario ya está ocupado. Elige otro o inicia sesión.');
    }

    // 4) guardar al usuario nuevo como usuario normal (rol 2) y activo (estado 1)
    $rol    = ROL_USUARIO;
    $estado = 1;

    // nunca se guarda la contraseña tal cual: se guarda su hash con bcrypt.
    // Así, aunque alguien vea la base de datos, no puede saber la contraseña real
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $insertar = $conexion->prepare('INSERT INTO usuarios (Nombre, usuario, contrasena, id_rol, estado) VALUES (?, ?, ?, ?, ?)');
    $insertar->bind_param('sssii', $nombre, $usuario, $hash, $rol, $estado);
    $insertar->execute();

    // 5) dejar al usuario con la sesión iniciada
    guardarSesion([
        'id'      => $conexion->insert_id,
        'Nombre'  => $nombre,
        'usuario' => $usuario,
        'id_rol'  => $rol,
    ]);

    responder(true, 'Cuenta creada. ¡Bienvenido!');

} catch (mysqli_sql_exception $e) {
    error_log('Error en registro: ' . $e->getMessage());

    // 1062 = dato repetido (dos personas registrando el mismo usuario al mismo tiempo)
    if ($e->getCode() === 1062) {
        responder(false, 'Ese usuario ya está ocupado. Elige otro o inicia sesión.');
    }
    responder(false, 'Ocurrió un error al crear la cuenta.');
}
