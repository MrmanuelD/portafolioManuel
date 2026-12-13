<?php
// =====================================================
// DESCARGAS PROTEGIDAS
// La carpeta descargas/ está bloqueada con .htaccess, así que
// los archivos solo se pueden obtener desde aquí, y solo si
// el usuario tiene la sesión iniciada y su cuenta está activa.
//
// Uso:  php/descargar.php?archivo=CV_Manuel_David.pdf
//       php/descargar.php?archivo=CV_Manuel_David.pdf&modo=ver   (se abre en el navegador)
// =====================================================

session_start();
define('CONEXION_HTML', true);
require 'conexion.php';
require_once 'sesion.php';

// sin sesión: a la página principal (ahí puede iniciar sesión)
if (!refrescarSesion($conexion)) {
    header('Location: ../index.php');
    exit;
}

// la sesión ya no se necesita: se libera para que el usuario pueda
// seguir navegando mientras se descarga el archivo
session_write_close();

// basename quita cualquier carpeta del nombre (evita trucos como ../../archivo)
$nombre  = basename($_GET['archivo'] ?? '');
$carpeta = realpath(__DIR__ . '/../descargas');
$ruta    = realpath($carpeta . DIRECTORY_SEPARATOR . $nombre);

// el archivo debe existir, estar dentro de descargas/ y no ser oculto (.htaccess)
if ($nombre === '' || $nombre[0] === '.' || !$ruta || !is_file($ruta)
    || strpos($ruta, $carpeta . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(404);
    exit('Archivo no encontrado.');
}

// tipo de archivo según su extensión
$tipos = [
    'pdf' => 'application/pdf',
    'mp4' => 'video/mp4',
    'sql' => 'text/plain; charset=utf-8',
];
$extension = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
$tipo = $tipos[$extension] ?? 'application/octet-stream';

// modo=ver abre el archivo en el navegador (para el visor del CV); si no, se descarga
$disposicion = ($_GET['modo'] ?? '') === 'ver' ? 'inline' : 'attachment';

// quita cualquier salida previa para no dañar el archivo
while (ob_get_level()) {
    ob_end_clean();
}

header('Content-Type: ' . $tipo);
header('Content-Disposition: ' . $disposicion . '; filename="' . $nombre . '"');
header('Content-Length: ' . filesize($ruta));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');   // que no se guarde en cachés compartidas

readfile($ruta);
exit;
