<?php
// =====================================================
// INICIAR SESIÓN
// Revisa que el usuario y la contraseña sean correctos
// en la tabla usuarios de la base "roles". Si lo son, deja
// al usuario con la sesión iniciada para que pueda ver las
// Actividades y el CV. Si es administrador, también puede
// entrar al panel de administrador.
// =====================================================

session_start();               // inicia la sesión para guardar los datos del usuario
require 'conexion.php';        // trae la conexión a la base de datos
require_once 'sesion.php';     // funciones para guardar la sesión

// este archivo solo funciona cuando se envía el formulario (método POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método no permitido.');
}

// guardar lo que escribió el usuario
$usuario    = trim($_POST['usuario'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

// los dos campos son obligatorios
if ($usuario === '' || $contrasena === '') {
    responder(false, 'Escribe tu usuario y tu contraseña.');
}

try {
    // buscar al usuario por su nombre de usuario
    $consulta = $conexion->prepare('SELECT id, Nombre, usuario, contrasena, id_rol, estado FROM usuarios WHERE usuario = ?');
    $consulta->bind_param('s', $usuario);
    $consulta->execute();
    $u = $consulta->get_result()->fetch_assoc();   // los datos del usuario (o null si no existe)

    // en la base ya no está la contraseña, solo su hash (bcrypt).
    // password_verify cifra lo que escribió el usuario y lo compara con el hash guardado.
    // Si el usuario no existe o la contraseña está mal, sale el mismo mensaje
    // para no darle pistas a alguien que quiera adivinar cuentas
    if (!$u || !password_verify($contrasena, $u['contrasena'])) {
        responder(false, 'Usuario o contraseña incorrectos.');
    }

    // aunque la contraseña sea correcta, si el admin lo dejó inactivo no entra
    if ((int) $u['estado'] !== 1) {
        responder(false, 'Tu cuenta se encuentra inactiva. Contacta al administrador.');
    }

    // si PHP algún día cambia el algoritmo por defecto, aprovechamos que
    // tenemos la contraseña correcta para guardarla con el hash nuevo
    if (password_needs_rehash($u['contrasena'], PASSWORD_DEFAULT)) {
        $nuevoHash = password_hash($contrasena, PASSWORD_DEFAULT);
        $act = $conexion->prepare('UPDATE usuarios SET contrasena = ? WHERE id = ?');
        $act->bind_param('si', $nuevoHash, $u['id']);
        $act->execute();
    }

    guardarSesion($u);

    responder(true, 'Sesión iniciada.', ['admin' => (int) $u['id_rol'] === ROL_ADMIN]);

} catch (mysqli_sql_exception $e) {
    error_log('Error en login: ' . $e->getMessage());
    responder(false, 'Ocurrió un error al iniciar sesión.');
}
