<?php
// =====================================================
// CERRAR SESIÓN
// Borra la sesión del usuario (del portafolio y del panel).
// Después de esto las Actividades y el CV se vuelven a bloquear.
// =====================================================

session_start();             // abre la sesión actual para poder borrarla
require_once 'sesion.php';

cerrarSesion();

// si se llamó desde JavaScript (POST), contesta en JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => true, 'mensaje' => 'Sesión cerrada.']);
    exit;
}

// si se abrió el archivo directo en el navegador, regresa a la página principal
header('Location: ../index.php');
exit;
