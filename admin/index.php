<?php
// =====================================================
// PANEL DE ADMINISTRADOR
// Solo hay un login: el del portafolio. Si no hay un
// administrador con sesión, se regresa al portafolio y se
// abre la ventana de login. Los datos de la tabla se
// cargan desde api.php con JavaScript (admin.js).
// =====================================================
session_start();

define('CONEXION_HTML', true);   // si falla la base de datos, la página carga igual
require __DIR__ . '/conexion.php';
$logueado = refrescarSesion($conexion);   // revisa que siga activo y vuelve a leer su rol

// caso 1: nadie ha iniciado sesión -> lo mandamos al portafolio para que entre
if (!$logueado) {
    header('Location: ../index.php?acceso=admin');
    exit;
}

// caso 2: sí inició sesión pero es usuario estándar y escribió la URL del panel a mano.
// No basta con esconder el botón, aquí el servidor lo frena con un 403
if (empty($_SESSION['admin_id'])) {
    http_response_code(403);
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>403 - Acceso denegado</title>
        <link rel="stylesheet" href="../CSS/style.css">
    </head>
    <body style="display:flex;align-items:center;justify-content:center;min-height:100vh;text-align:center;padding:2rem;">
        <div>
            <h1 style="font-size:4rem;">403</h1>
            <p style="margin:1rem 0 2rem;">No tienes permiso para entrar al panel de administrador.</p>
            <a href="../index.php" class="btn-enviar" style="text-decoration:none;">Volver al inicio</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$nombre = htmlspecialchars($_SESSION['admin_nombre'], ENT_QUOTES, 'UTF-8');
$csrf   = $_SESSION['csrf'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administrador</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="admin.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body class="admin" data-csrf="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

    <!-- ===== PANEL ===== -->
    <header class="adm-barra">
        <a href="../index.php" class="logo">MM <span>Admin</span></a>
        <div class="adm-barra-der">
            <span class="adm-yo"><i class="bx bx-user-circle"></i> <?= $nombre ?></span>
            <a href="../index.php" class="adm-btn adm-btn-ghost" title="Ver portafolio"><i class="bx bx-home"></i><span class="adm-txt"> Portafolio</span></a>
            <button type="button" class="adm-btn adm-btn-ghost" id="btn-salir" title="Cerrar sesión"><i class="bx bx-log-out"></i><span class="adm-txt"> Salir</span></button>
        </div>
    </header>

    <main class="adm-main">

        <div class="adm-titulo">
            <div>
                <h1>Usuarios</h1>
                <p class="adm-sub">Administra las cuentas, sus roles y su estado.</p>
            </div>
            <button type="button" class="adm-btn adm-btn-primario" id="btn-nuevo"><i class="bx bx-user-plus"></i> Nuevo usuario</button>
        </div>

        <!-- resumen -->
        <div class="adm-stats">
            <div class="adm-stat"><i class="bx bx-group"></i><div><strong id="st-total">0</strong><span>Total</span></div></div>
            <div class="adm-stat"><i class="bx bx-shield-quarter"></i><div><strong id="st-admins">0</strong><span>Administradores</span></div></div>
            <div class="adm-stat"><i class="bx bx-check-circle"></i><div><strong id="st-activos">0</strong><span>Activos</span></div></div>
            <div class="adm-stat"><i class="bx bx-block"></i><div><strong id="st-inactivos">0</strong><span>Inactivos</span></div></div>
        </div>

        <!-- filtros -->
        <div class="adm-filtros">
            <div class="adm-buscar">
                <i class="bx bx-search"></i>
                <input type="search" id="buscar" placeholder="Buscar por nombre o usuario..." aria-label="Buscar">
            </div>
            <select id="filtro-rol" aria-label="Filtrar por rol">
                <option value="">Todos los roles</option>
            </select>
        </div>

        <!-- tabla -->
        <div class="adm-tabla-wrap">
            <table class="adm-tabla">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre completo</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th class="adm-th-acc">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tbody">
                    <tr><td colspan="6" class="adm-vacio">Cargando...</td></tr>
                </tbody>
            </table>
        </div>

        <!-- paginación -->
        <div class="adm-paginacion" id="paginacion" hidden>
            <div class="adm-pag-info">
                <span id="pag-info"></span>
                <label class="adm-pag-por">Por página
                    <select id="pag-tamano" aria-label="Usuarios por página">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </label>
            </div>
            <nav class="adm-pag-botones" id="pag-botones" aria-label="Paginación"></nav>
        </div>
    </main>

    <!-- ===== MODAL CREAR / EDITAR ===== -->
    <dialog class="adm-modal" id="modal-usuario">
        <form id="form-usuario" novalidate>
            <div class="adm-modal-cab">
                <h2 id="modal-titulo">Nuevo usuario</h2>
                <button type="button" class="adm-cerrar" data-cerrar aria-label="Cerrar"><i class="bx bx-x"></i></button>
            </div>

            <input type="hidden" name="id">

            <label>Nombre completo
                <input type="text" name="nombre" maxlength="100" required>
            </label>
            <label>Usuario
                <input type="text" name="usuario" maxlength="100" pattern="[A-Za-z0-9._\-]{3,100}" autocomplete="off" required>
            </label>
            <label>Contraseña
                <div class="adm-pass">
                    <!-- sin "required": al editar se puede dejar vacía (admin.js lo pide solo al crear) -->
                    <input type="password" name="contrasena" minlength="6" maxlength="100" autocomplete="new-password">
                    <button type="button" class="adm-ojo" id="btn-ojo" aria-label="Mostrar contraseña"><i class="bx bx-show"></i></button>
                </div>
                <!-- este texto solo aparece al editar (lo muestra admin.js) -->
                <small id="pass-ayuda" class="adm-sub" hidden>Déjala vacía para conservar la contraseña actual.</small>
            </label>
            <label>Rol
                <select name="id_rol" required></select>
            </label>

            <div class="adm-fila-switch">
                <span>Estado</span>
                <label class="switch">
                    <input type="checkbox" name="estado" value="1" checked>
                    <span class="switch-slider"></span>
                </label>
                <span class="adm-switch-txt" id="estado-txt">Activo</span>
            </div>

            <p class="adm-estado" role="status"></p>

            <div class="adm-modal-pie">
                <button type="button" class="adm-btn adm-btn-ghost" data-cerrar>Cancelar</button>
                <button type="submit" class="adm-btn adm-btn-primario"><i class="bx bx-save"></i> Guardar</button>
            </div>
        </form>
    </dialog>

    <!-- ===== MODAL CONFIRMAR ELIMINAR ===== -->
    <dialog class="adm-modal adm-modal-chico" id="modal-eliminar">
        <div class="adm-eliminar-icono"><i class="bx bx-trash"></i></div>
        <h2>¿Eliminar usuario?</h2>
        <p class="adm-sub">Se eliminará a <strong id="eliminar-nombre"></strong>. Esta acción no se puede deshacer.</p>
        <div class="adm-modal-pie">
            <button type="button" class="adm-btn adm-btn-ghost" data-cerrar>Cancelar</button>
            <button type="button" class="adm-btn adm-btn-peligro" id="btn-confirmar-eliminar"><i class="bx bx-trash"></i> Eliminar</button>
        </div>
    </dialog>

    <!-- avisos -->
    <div class="adm-toasts" id="toasts" aria-live="polite"></div>


    <script src="admin.js"></script>
</body>

</html>
