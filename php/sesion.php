<?php
// =====================================================
// FUNCIONES DE SESIÓN
// Las usan el login y registro del portafolio y el panel
// de administrador, para que todos compartan la misma sesión.
// =====================================================

const ROL_ADMIN = 1;    // id del rol "Administrador" en la tabla roles
const ROL_USUARIO = 2;  // id del rol "UsuarioEstandar"

// guarda en la sesión los datos del usuario que acaba de entrar
// $u debe traer: id, Nombre, usuario, id_rol
function guardarSesion(array $u)
{
    session_regenerate_id(true);   // crea un id de sesión nuevo por seguridad
    $_SESSION['usuario_id'] = (int) $u['id'];
    $_SESSION['nombre']     = $u['Nombre'];
    $_SESSION['usuario']    = $u['usuario'];
    $_SESSION['id_rol']     = (int) $u['id_rol'];
    unset($_SESSION['csrf']);
    actualizarPermisosAdmin();
}

// si el usuario es administrador le da acceso al panel, si no, se lo quita
function actualizarPermisosAdmin()
{
    if (($_SESSION['id_rol'] ?? 0) === ROL_ADMIN) {
        $_SESSION['admin_id']     = $_SESSION['usuario_id'];
        $_SESSION['admin_nombre'] = $_SESSION['nombre'];
        // token para proteger las acciones del panel
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
    } else {
        unset($_SESSION['admin_id'], $_SESSION['admin_nombre'], $_SESSION['csrf']);
    }
}

// vuelve a leer al usuario de la base de datos
// si lo eliminaron o lo desactivaron, le cierra la sesión
// regresa true si la sesión sigue siendo válida
function refrescarSesion($conexion)
{
    if (empty($_SESSION['usuario_id'])) {
        // sin usuario no puede haber permisos de admin (limpia sesiones viejas del panel)
        unset($_SESSION['admin_id'], $_SESSION['admin_nombre'], $_SESSION['csrf']);
        return false;
    }
    if (!$conexion) {
        return true;   // sin base de datos no se puede revisar; se deja como estaba
    }

    $id = (int) $_SESSION['usuario_id'];
    $c = $conexion->prepare('SELECT Nombre, usuario, id_rol, estado FROM usuarios WHERE id = ?');
    $c->bind_param('i', $id);
    $c->execute();
    $u = $c->get_result()->fetch_assoc();

    if (!$u || (int) $u['estado'] !== 1) {
        cerrarSesion();
        return false;
    }

    // por si el admin le cambió el nombre o el rol
    $_SESSION['nombre']  = $u['Nombre'];
    $_SESSION['usuario'] = $u['usuario'];
    $_SESSION['id_rol']  = (int) $u['id_rol'];
    actualizarPermisosAdmin();
    return true;
}

// borra toda la sesión (del portafolio y del panel)
function cerrarSesion()
{
    $_SESSION = [];

    // borra la cookie de la sesión poniéndole una fecha que ya pasó
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
