<?php
// =====================================================
// API DEL PANEL DE ADMINISTRADOR
// Todas las acciones llegan por POST con un campo "accion":
//   logout, listar, crear, editar, estado, eliminar
// Solo un administrador (id_rol = 1) activo puede usarla.
// Si un usuario estándar intenta usarla, responde 403 aunque
// mande la petición directo sin pasar por la página.
// Las contraseñas se guardan cifradas con bcrypt (password_hash).
// No tiene login propio: se entra con el login del portafolio (php/login.php).
// La sesión es la misma que la del portafolio: si un admin
// entra desde el portafolio, ya puede usar el panel.
// =====================================================

session_start();
require __DIR__ . '/conexion.php';   // conexión + funciones de sesión (php/sesion.php)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método no permitido.');
}

$accion = $_POST['accion'] ?? '';

try {

    // ---------- LOGOUT ----------
    if ($accion === 'logout') {
        cerrarSesion();
        responder(true, 'Sesión cerrada.');
    }

    // =========================================================
    // De aquí para abajo se necesita ser administrador
    // =========================================================

    // vuelve a leer al usuario: si lo desactivaron, eliminaron o le quitaron el rol, pierde el acceso
    if (!refrescarSesion($conexion)) {
        // no hay nadie con sesión (o lo desactivaron/eliminaron): 401 = no autenticado
        http_response_code(401);
        responder(false, 'Tu sesión expiró. Inicia sesión de nuevo.', ['sesion' => false]);
    }
    if (empty($_SESSION['admin_id'])) {
        // sí hay sesión, pero es de un usuario estándar.
        // Aunque mande la petición a mano (con Postman, la consola, etc.) aquí se le rechaza.
        // 403 = sabemos quién eres, pero no tienes permiso
        http_response_code(403);
        responder(false, 'No tienes permiso para usar el panel de administrador.', ['sesion' => false]);
    }

    // el token debe coincidir con el que se generó al iniciar sesión
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        responder(false, 'La página está desactualizada. Recárgala.', ['sesion' => false]);
    }

    $yo = (int) $_SESSION['admin_id'];

    // lee y valida los datos del formulario de crear/editar
    // $contrasenaObligatoria: al crear sí se pide; al editar se puede dejar vacía
    // para conservar la que ya tenía (porque ya no la podemos mostrar, está cifrada)
    function leerFormulario($conexion, $contrasenaObligatoria = true)
    {
        $d = [
            'nombre'     => trim($_POST['nombre'] ?? ''),
            'usuario'    => trim($_POST['usuario'] ?? ''),
            'contrasena' => $_POST['contrasena'] ?? '',
            'id_rol'     => (int) ($_POST['id_rol'] ?? 0),
            'estado'     => ($_POST['estado'] ?? '1') === '1' ? 1 : 0,
        ];

        if ($d['nombre'] === '' || mb_strlen($d['nombre']) > 100) {
            responder(false, 'El nombre completo es obligatorio (máx. 100 caracteres).');
        }
        if (!preg_match('/^[A-Za-z0-9._-]{3,100}$/', $d['usuario'])) {
            responder(false, 'El usuario debe tener de 3 a 100 caracteres: letras, números, punto, guion o guion bajo.');
        }
        // solo se valida la contraseña si es obligatoria o si escribieron una nueva
        $escribioContrasena = $d['contrasena'] !== '';
        if ($contrasenaObligatoria || $escribioContrasena) {
            if (mb_strlen($d['contrasena']) < 6 || mb_strlen($d['contrasena']) > 100) {
                responder(false, 'La contraseña debe tener entre 6 y 100 caracteres.');
            }
        }

        $c = $conexion->prepare('SELECT id FROM roles WHERE id = ?');
        $c->bind_param('i', $d['id_rol']);
        $c->execute();
        if ($c->get_result()->num_rows === 0) {
            responder(false, 'Selecciona un rol válido.');
        }

        return $d;
    }

    // revisa que el nombre de usuario no lo tenga otra persona
    function usuarioOcupado($conexion, $usuario, $excluirId = 0)
    {
        $c = $conexion->prepare('SELECT id FROM usuarios WHERE usuario = ? AND id <> ?');
        $c->bind_param('si', $usuario, $excluirId);
        $c->execute();
        return $c->get_result()->num_rows > 0;
    }

    $id = (int) ($_POST['id'] ?? 0);

    switch ($accion) {

        // ---------- LISTAR ----------
        case 'listar':
            $usuarios = $conexion->query(
                // la contraseña NO se manda al navegador: aunque sea un hash, no tiene por qué salir de la base
                'SELECT u.id, u.Nombre AS nombre, u.usuario, u.id_rol, r.descripcion AS rol, u.estado
                 FROM usuarios u JOIN roles r ON r.id = u.id_rol
                 ORDER BY u.id'
            )->fetch_all(MYSQLI_ASSOC);

            $roles = $conexion->query('SELECT id, descripcion FROM roles ORDER BY id')->fetch_all(MYSQLI_ASSOC);

            responder(true, '', ['usuarios' => $usuarios, 'roles' => $roles, 'yo' => $yo]);

        // ---------- CREAR ----------
        case 'crear':
            $d = leerFormulario($conexion);
            if (usuarioOcupado($conexion, $d['usuario'])) {
                responder(false, 'Ese nombre de usuario ya existe.');
            }

            // igual que en el registro: se guarda el hash, nunca la contraseña real
            $hash = password_hash($d['contrasena'], PASSWORD_DEFAULT);

            $c = $conexion->prepare('INSERT INTO usuarios (Nombre, usuario, contrasena, id_rol, estado) VALUES (?, ?, ?, ?, ?)');
            $c->bind_param('sssii', $d['nombre'], $d['usuario'], $hash, $d['id_rol'], $d['estado']);
            $c->execute();

            responder(true, 'Usuario creado.');

        // ---------- EDITAR ----------
        case 'editar':
            $d = leerFormulario($conexion, false);   // false = la contraseña es opcional al editar

            // para no quedarse sin acceso, el admin no puede quitarse su rol ni desactivarse
            if ($id === $yo && ($d['id_rol'] !== ROL_ADMIN || $d['estado'] !== 1)) {
                responder(false, 'No puedes quitarte el rol de administrador ni desactivar tu propia cuenta.');
            }
            if (usuarioOcupado($conexion, $d['usuario'], $id)) {
                responder(false, 'Ese nombre de usuario ya existe.');
            }

            if ($d['contrasena'] !== '') {
                // el admin escribió una contraseña nueva: se cifra y se actualiza junto con lo demás
                $hash = password_hash($d['contrasena'], PASSWORD_DEFAULT);
                $c = $conexion->prepare('UPDATE usuarios SET Nombre = ?, usuario = ?, contrasena = ?, id_rol = ?, estado = ? WHERE id = ?');
                $c->bind_param('sssiii', $d['nombre'], $d['usuario'], $hash, $d['id_rol'], $d['estado'], $id);
            } else {
                // la dejó vacía: no tocamos la columna contrasena y se queda la que tenía
                $c = $conexion->prepare('UPDATE usuarios SET Nombre = ?, usuario = ?, id_rol = ?, estado = ? WHERE id = ?');
                $c->bind_param('ssiii', $d['nombre'], $d['usuario'], $d['id_rol'], $d['estado'], $id);
            }
            $c->execute();

            if ($id === $yo) {
                $_SESSION['admin_nombre'] = $_SESSION['nombre'] = $d['nombre'];
            }
            responder(true, 'Usuario actualizado.');

        // ---------- ACTIVAR / DESACTIVAR ----------
        case 'estado':
            $estado = ($_POST['estado'] ?? '') === '1' ? 1 : 0;
            if ($id === $yo && $estado === 0) {
                responder(false, 'No puedes desactivar tu propia cuenta.');
            }

            $c = $conexion->prepare('UPDATE usuarios SET estado = ? WHERE id = ?');
            $c->bind_param('ii', $estado, $id);
            $c->execute();
            // affected_rows da 0 tanto si el usuario no existe como si ya tenía ese estado,
            // así que en ese caso revisamos si de verdad existe (también con consulta preparada)
            if ($c->affected_rows === 0) {
                $existe = $conexion->prepare('SELECT 1 FROM usuarios WHERE id = ?');
                $existe->bind_param('i', $id);
                $existe->execute();
                if ($existe->get_result()->num_rows === 0) {
                    responder(false, 'El usuario ya no existe.');
                }
            }

            responder(true, $estado ? 'Usuario activado.' : 'Usuario desactivado.');

        // ---------- ELIMINAR ----------
        case 'eliminar':
            if ($id === $yo) {
                responder(false, 'No puedes eliminar tu propia cuenta.');
            }

            $c = $conexion->prepare('DELETE FROM usuarios WHERE id = ?');
            $c->bind_param('i', $id);
            $c->execute();

            responder($c->affected_rows > 0, $c->affected_rows > 0 ? 'Usuario eliminado.' : 'El usuario ya no existe.');

        default:
            responder(false, 'Acción no válida.');
    }

} catch (mysqli_sql_exception $e) {
    error_log('Error en panel admin: ' . $e->getMessage());

    // 1062 = dato repetido (por ejemplo, el usuario ya existe)
    if ($e->getCode() === 1062) {
        responder(false, 'Ese nombre de usuario ya existe.');
    }
    responder(false, 'Ocurrió un error con la base de datos.');
}
