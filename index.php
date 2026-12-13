<?php
// revisa si el usuario inició sesión
// sirve para mostrar u ocultar las Actividades y el CV
session_start();

// revisa en la base "roles" que el usuario siga existiendo y activo
// (si un admin lo desactivó o lo eliminó, aquí se le cierra la sesión)
define('CONEXION_HTML', true);   // si falla la base de datos, la página carga igual
require 'php/conexion.php';
require_once 'php/sesion.php';

// $logueado es true si hay un usuario con sesión iniciada y activo
$logueado = refrescarSesion($conexion);

// $esAdmin es true si el usuario tiene rol de administrador
$esAdmin = $logueado && !empty($_SESSION['admin_id']);

// nombre y usuario para mostrarlos en la página
// htmlspecialchars evita que alguien meta código HTML en su nombre
$nombre   = $logueado ? htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8') : '';
$usuario  = $logueado ? htmlspecialchars($_SESSION['usuario'] ?? '', ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portafolio Web</title>

    <link rel="stylesheet" href="CSS/style.css">

    <!-- iconos -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>


<body data-sesion="<?= $logueado ? '1' : '0' ?>">

    <!-- barra de arriba -->
    <header class="navbar">

        <a href="#Inicio" class="logo">MM <span>Manuel David</span></a>

        <!-- botón del menú para celular -->
        <button class="hamburguesa" id="btn-menu" aria-label="Abrir menú">
            <span class="barra"></span>
            <span class="barra"></span>
            <span class="barra"></span>
        </button>

        <ul class="navmenu" id="nav-menu">
            <li><a href="#Inicio">Inicio</a></li>
            <li><a href="#SobreMi">Sobre Mi</a></li>
            <li><a href="#Actividades">Actividades</a></li>
            <li><a href="#habilidades">Habilidades</a></li>
            <li><a href="#Contacto">Contacto</a></li>
            <li><button type="button" class="btn-cuenta" id="btn-cuenta"><i class="bx bx-user"></i> <?= $logueado ? $nombre : 'Iniciar sesión' ?></button></li>
        </ul>

    </header>


    <main>

        <!-- ===== INICIO ===== -->
        <section class="inicio" id="Inicio">

            <div class="inicio-contenido">

                <p class="inicio-etiqueta">Portafolio Personal</p>

                <h1>Hola, soy <span>Manuel</span></h1>

                <p class="inicio-texto">
                    Soy estudiante de Ingeniería en Tecnologías de la Información e
                    Innovación Digital y me interesa el desarrollo de aplicaciones web,
                    bases de datos y los microcontroladores. En este espacio comparto
                    mis proyectos, actividades y todo lo que voy aprendiendo en el camino.
                </p>

                <?php if ($logueado): ?>
                    <button type="button" class="btn-inicio" id="btn-cv"><i class="bx bx-file"></i> CV</button>
                <?php else: ?>
                    <!-- sin sesión: el botón CV sale con candado y al darle clic abre el login -->
                    <button type="button" class="btn-inicio btn-bloqueado" id="btn-cv" data-requiere-sesion="Inicia sesión para ver mi CV."><i class="bx bx-lock-alt"></i> CV</button>
                <?php endif; ?>

                <div class="inicio-redes">
                    <a href="https://www.instagram.com/mr_manueld" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
                    <a href="https://www.facebook.com/share/192n323ZsS/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
                    <a href="https://x.com/mr_manueld1" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="bx bxl-twitter"></i></a>
                </div>
            </div>

            <div class="inicio-imagen">

                <div class="imagen-wrap">

                    <img src="imagenes/WhatsApp Image 2026-10-21 at 7.18.45 AM.jpeg" alt="Imagen de Manuel">

                    <!-- laptop hecha solo con css -->
                    <div class="laptop">
                        <div class="laptop-pantalla">
                            <span class="linea l1"></span>
                            <span class="linea l2"></span>
                            <span class="linea l3"></span>
                            <span class="linea l4"></span>
                            <span class="cursor"></span>
                        </div>
                        <div class="laptop-base"></div>
                    </div>

                    <!-- iconos que flotan alrededor de la foto -->
                    <i class="bx bxl-html5 icono-flotante ic1"></i>
                    <i class="bx bx-chip icono-flotante ic2"></i>
                    <i class="bx bx-data icono-flotante ic3"></i>
                    <i class="bx bx-code-alt icono-flotante ic4"></i>

                </div>
            </div>

        </section>


        <!-- ===== SOBRE MÍ ===== -->
        <section class="SobreMi" id="SobreMi">

            <h2 class="revelar">Sobre Mi</h2>

            <div class="sobre-grid">

                <!-- texto -->
                <div class="sobre-texto revelar" style="--retraso: 0.1s">
                    <h3>Estudiante apasionado por la tecnología</h3>

                    <p>
                        Soy estudiante de Ingeniería en Tecnologías de la Información e
                        Innovación Digital. Me gusta crear cosas que funcionen: desde aplicaciones
                        web hasta proyectos con microcontroladores.
                    </p>
                    <p>
                        Siempre estoy aprendiendo algo nuevo y buscando proyectos donde
                        pueda poner en práctica lo que estudio.
                    </p>
                </div>

                <!-- tarjetas -->
                <div class="sobre-tarjetas">

                    <article class="tarjeta revelar" style="--retraso: 0.2s">
                        <div class="tarjeta-icono"><i class="bx bx-book-alt"></i></div>
                        <h4>Estudios</h4>
                        <p>Ing. en Tecnologías de la Información e Innovación Digital</p>
                    </article>

                    <article class="tarjeta revelar" style="--retraso: 0.3s">
                        <div class="tarjeta-icono"><i class="bx bx-map"></i></div>
                        <h4>Ubicación</h4>
                        <p>Gato de Lara, Angostura Sinaloa</p>
                    </article>

                    <article class="tarjeta revelar" style="--retraso: 0.4s">
                        <div class="tarjeta-icono"><i class="bx bx-chip"></i></div>
                        <h4>Intereses</h4>
                        <p>Desarrollo web, bases de datos y microcontroladores</p>
                    </article>

                    <article class="tarjeta revelar" style="--retraso: 0.5s">
                        <div class="tarjeta-icono"><i class="bx bx-world"></i></div>
                        <h4>Idiomas</h4>
                        <p>Español (nativo) · Inglés (B1)</p>
                    </article>

                </div>
            </div>
        </section>


        <!-- ===== ACTIVIDADES ===== -->
        <section class="Actividades" id="Actividades">

            <h2 class="revelar">Actividades</h2>
            <p class="actividades-intro revelar" style="--retraso: 0.1s">
                Estas son algunas de las actividades que he realizado. Puedes descargar cada una.
            </p>

            <?php if (!$logueado): ?>
                <!-- sin sesión: se muestra este aviso en lugar de las actividades -->
                <div class="bloqueo-caja revelar" style="--retraso: 0.2s">
                    <i class="bx bx-lock-alt"></i>
                    <h3>Contenido para usuarios registrados</h3>
                    <p>Inicia sesión o crea una cuenta para ver y descargar mis actividades.</p>
                    <button type="button" class="btn-descarga" data-requiere-sesion="Inicia sesión para ver las actividades.">
                        <i class="bx bx-log-in"></i> Iniciar sesión
                    </button>
                </div>
            <?php else: ?>
            <!-- con sesión: se muestran las actividades para descargar -->
            <div class="actividades-grid">

                <!-- Lookly -->
                <article class="act-card revelar" style="--retraso: 0.1s">
                    <div class="act-imagen">
                        <img src="imagenes/actividad1.jpg" alt="Pantalla de agendar cita del sistema Lookly" loading="lazy">
                    </div>
                    <div class="act-cuerpo">
                        <h3>Lookly: Manual de Usuario</h3>
                        <p>Manual del sistema de escritorio para gestionar citas y ventas de un salón de belleza, desarrollado en Programación Orientada a Objetos.</p>
                        <a href="php/descargar.php?archivo=Manual_Usuario_Lookly.pdf" class="btn-descarga" download>
                            <i class="bx bx-download"></i> Descargar
                        </a>
                    </div>
                </article>

                <!-- AutoFix -->
                <article class="act-card revelar" style="--retraso: 0.2s">
                    <div class="act-imagen">
                        <img src="imagenes/actividad2.jpg" alt="Diagrama relacional de la base de datos AutoFix" loading="lazy">
                    </div>
                    <div class="act-cuerpo">
                        <h3>Examen de Base de Datos: AutoFix</h3>
                        <p>Script SQL que crea la base de datos de un taller mecánico: refacciones, categorías, vehículos y órdenes de servicio con sus llaves y restricciones.</p>
                        <a href="php/descargar.php?archivo=EXAMEN_BASE_DE_DATOS_MDMM.sql" class="btn-descarga" download>
                            <i class="bx bx-download"></i> Descargar
                        </a>
                    </div>
                </article>

                <!-- Robot LEGO -->
                <article class="act-card revelar" style="--retraso: 0.3s">
                    <div class="act-imagen">
                        <img src="imagenes/actividad3.jpg" alt="Robot LEGO Mindstorms programado desde una laptop" loading="lazy">
                    </div>
                    <div class="act-cuerpo">
                        <h3>Robot LEGO Mindstorms</h3>
                        <p>Prueba de un robot LEGO Mindstorms programado por bloques desde la laptop, con el que practiqué lógica de programación y control de motores.</p>
                        <a href="php/descargar.php?archivo=Robot_LEGO_Mindstorms.mp4" class="btn-descarga" download>
                            <i class="bx bx-download"></i> Descargar video
                        </a>
                    </div>
                </article>

                <!-- Ecopuntos: dos fotos del proyecto y documentación -->
                <article class="act-card revelar" style="--retraso: 0.4s">
                    <div class="act-imagen act-imagen--doble">
                        <img src="imagenes/ecopuntos1.jpg" alt="Máquina de reciclaje Ecopuntos con pantalla y teclado" loading="lazy">
                        <img src="imagenes/ecopuntos2.jpg" alt="Armando el circuito de la máquina Ecopuntos" loading="lazy">
                    </div>
                    <div class="act-cuerpo">
                        <h3>Ecopuntos</h3>
                        <p>Máquina de reciclaje con microcontrolador, pantalla LCD y teclado: el usuario ingresa su NIP, deposita sus botellas y acumula puntos. Recicla, suma y gana.</p>
                        <a href="php/descargar.php?archivo=DocumentacionEcopuntos.pdf" class="btn-descarga" download>
                            <i class="bx bx-download"></i> Descargar
                        </a>
                    </div>
                </article>

            </div>
            <?php endif; ?>
        </section>


        <!-- ===== HABILIDADES ===== -->
        <section class="habilidades" id="habilidades">

            <h2 class="revelar">Habilidades</h2>
            <p class="habilidades-intro revelar" style="--retraso: 0.1s">
                Estas son las tecnologías que uso y las cualidades que me ayudan a trabajar mejor.
            </p>

            <!-- técnicas -->
            <div class="habilidades-grupo">
                <h3 class="habilidades-subtitulo revelar">Habilidades técnicas</h3>

                <div class="habilidades-grid">

                    <div class="habilidad revelar" style="--retraso: 0.1s; --nivel: 85%">
                        <div class="habilidad-top">
                            <span><i class="bx bxl-html5"></i> HTML y CSS</span>
                            <span class="habilidad-pct">85%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.2s; --nivel: 70%">
                        <div class="habilidad-top">
                            <span><i class="bx bxl-javascript"></i> JavaScript</span>
                            <span class="habilidad-pct">70%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.3s; --nivel: 95%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-data"></i> Bases de datos (SQL)</span>
                            <span class="habilidad-pct">95%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.4s; --nivel: 80%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-chip"></i> Microcontroladores</span>
                            <span class="habilidad-pct">80%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.5s; --nivel: 90%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-code-alt"></i> Programación Orientada a Objetos</span>
                            <span class="habilidad-pct">90%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.6s; --nivel: 55%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-world"></i> Inglés (B1)</span>
                            <span class="habilidad-pct">55%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                </div>
            </div>

            <!-- blandas -->
            <div class="habilidades-grupo">
                <h3 class="habilidades-subtitulo revelar">Habilidades blandas</h3>

                <div class="habilidades-grid">

                    <div class="habilidad revelar" style="--retraso: 0.1s; --nivel: 100%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-group"></i> Trabajo en equipo</span>
                            <span class="habilidad-pct">100%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.2s; --nivel: 100%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-conversation"></i> Comunicación</span>
                            <span class="habilidad-pct">100%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.3s; --nivel: 100%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-bulb"></i> Resolución de problemas</span>
                            <span class="habilidad-pct">100%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.4s; --nivel: 100%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-brain"></i> Aprendizaje autónomo</span>
                            <span class="habilidad-pct">100%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.5s; --nivel: 100%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-task"></i> Responsabilidad</span>
                            <span class="habilidad-pct">100%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                    <div class="habilidad revelar" style="--retraso: 0.6s; --nivel: 100%">
                        <div class="habilidad-top">
                            <span><i class="bx bx-refresh"></i> Adaptabilidad</span>
                            <span class="habilidad-pct">100%</span>
                        </div>
                        <div class="habilidad-pista"><div class="habilidad-relleno"></div></div>
                    </div>

                </div>
            </div>

        </section>


        <!-- ===== CONTACTO ===== -->
        <section class="Contacto" id="Contacto">

            <h2 class="revelar">Contacto</h2>
            <p class="contacto-intro revelar" style="--retraso: 0.1s">
                ¿Tienes un proyecto, una duda o quieres trabajar conmigo? Escríbeme y te respondo lo antes posible.
            </p>

            <div class="contacto-grid">

                <!-- datos y redes -->
                <div class="contacto-info revelar" style="--retraso: 0.2s">

                    <ul class="contacto-lista">
                        <li>
                            <div class="contacto-icono"><i class="bx bx-map"></i></div>
                            <div>
                                <h4>Ubicación</h4>
                                <p>Angostura, Sinaloa, México</p>
                            </div>
                        </li>
                        <li>
                            <div class="contacto-icono"><i class="bx bx-home"></i></div>
                            <div>
                                <h4>Domicilio</h4>
                                <p>Gato de Lara, Angostura, Sinaloa</p>
                            </div>
                        </li>
                        <li>
                            <div class="contacto-icono"><i class="bx bx-envelope"></i></div>
                            <div>
                                <h4>Email</h4>
                                <a href="mailto:manueldavidmercadomendivil@gmail.com">manueldavidmercadomendivil@gmail.com</a>
                            </div>
                        </li>
                        <li>
                            <div class="contacto-icono"><i class="bx bx-mobile-alt"></i></div>
                            <div>
                                <h4>Celular</h4>
                                <a href="tel:+526692474940">+52 669 247 4940</a>
                            </div>
                        </li>
                    </ul>

                    <div>
                        <h4 class="contacto-redes-titulo">Sígueme</h4>
                        <div class="contacto-redes">
                            <a href="https://www.instagram.com/mr_manueld" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
                            <a href="https://www.facebook.com/share/192n323ZsS/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
                            <a href="https://x.com/mr_manueld1" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="bx bxl-twitter"></i></a>
                        </div>
                    </div>
                </div>

                <!-- formulario -->
                <form class="contacto-form revelar" id="form-contacto" style="--retraso: 0.3s" novalidate>

                    <label for="cf-nombre">Nombre
                        <input type="text" id="cf-nombre" name="nombre" placeholder="Tu nombre" autocomplete="name" required>
                    </label>

                    <label for="cf-email">Email
                        <input type="email" id="cf-email" name="email" placeholder="tucorreo@ejemplo.com" autocomplete="email" required>
                    </label>

                    <label for="cf-asunto">Asunto
                        <input type="text" id="cf-asunto" name="asunto" placeholder="¿Sobre qué quieres hablar?" required>
                    </label>

                    <label for="cf-mensaje">Mensaje
                        <textarea id="cf-mensaje" name="mensaje" rows="6" placeholder="Escribe tu mensaje aquí" required></textarea>
                    </label>

                    <button type="submit" class="btn-enviar">
                        <i class="bx bx-send"></i> Enviar
                    </button>

                    <p class="contacto-estado" id="contacto-estado" role="status"></p>
                </form>

            </div>
        </section>

    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">

        <div class="footer-grid">

            <!-- redes sociales -->
            <div class="footer-col">
                <a href="#Inicio" class="logo">MM <span>Manuel David</span></a>
                <p class="footer-texto">Sígueme en mis redes sociales.</p>
                <div class="footer-redes">
                    <a href="https://www.instagram.com/mr_manueld" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bx bxl-instagram"></i></a>
                    <a href="https://www.facebook.com/share/192n323ZsS/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bx bxl-facebook"></i></a>
                    <a href="https://x.com/mr_manueld1" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="bx bxl-twitter"></i></a>
                </div>
            </div>

            <!-- menú -->
            <div class="footer-col">
                <h4>Menú</h4>
                <ul class="footer-menu">
                    <li><a href="#Inicio">Inicio</a></li>
                    <li><a href="#SobreMi">Sobre Mi</a></li>
                    <li><a href="#Actividades">Actividades</a></li>
                    <li><a href="#habilidades">Habilidades</a></li>
                    <li><a href="#Contacto">Contacto</a></li>
                </ul>
            </div>

            <!-- mapa de ubicación -->
            <div class="footer-col">
                <h4>Ubicación</h4>
                <iframe class="footer-mapa"
                    title="Mapa de ubicación: Leopoldo Sánchez Celis (Gato de Lara), Angostura, Sinaloa"
                    src="https://maps.google.com/maps?q=Leopoldo%20S%C3%A1nchez%20Celis,%20Angostura,%20Sinaloa,%20M%C3%A9xico&z=14&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

        </div>

        <!-- barra inferior: copyright, desarrollador y año -->
        <div class="footer-copy">
            <p>Copyright &copy; <span id="anio">2026</span> Manuel David Mercado Mendivil. Todos los derechos reservados.</p>
            <p>Desarrollado por <strong>Manuel David</strong></p>
        </div>

    </footer>

    <!-- el año se actualiza solo -->
    <script>
        document.getElementById('anio').textContent = new Date().getFullYear();
    </script>


    <!-- ===== VENTANA DEL CV (solo existe si hay sesión) ===== -->
    <?php if ($logueado): ?>
    <div class="cv-modal" id="cv-modal" aria-hidden="true">
        <div class="cv-caja" role="dialog" aria-modal="true" aria-label="Curriculum Vitae">
            <div class="cv-barra">
                <h3>Mi Curriculum</h3>
                <div class="cv-acciones">
                    <a href="php/descargar.php?archivo=CV_Manuel_David.pdf" class="btn-inicio" download>
                        <i class="bx bx-download"></i> Descargar
                    </a>
                    <button type="button" class="cv-cerrar" id="cv-cerrar" aria-label="Cerrar">&times;</button>
                </div>
            </div>
            <iframe class="cv-visor" id="cv-visor" title="Vista previa del CV"></iframe>
        </div>
    </div>
    <?php endif; ?>

    <!-- ===== VENTANA DE LOGIN Y REGISTRO ===== -->
    <div class="auth-modal" id="auth-modal" aria-hidden="true">
        <div class="auth-caja" role="dialog" aria-modal="true" aria-label="Cuenta">

            <button type="button" class="auth-cerrar" id="auth-cerrar" aria-label="Cerrar">&times;</button>

            <!-- mensaje que sale arriba cuando se intenta abrir algo bloqueado -->
            <p class="auth-aviso" id="auth-aviso" hidden></p>

            <!-- pestañas -->
            <div class="auth-tabs" id="auth-tabs">
                <button type="button" class="auth-tab activo" data-vista="login">Iniciar sesión</button>
                <button type="button" class="auth-tab" data-vista="registro">Registrarme</button>
            </div>

            <!-- formulario de login -->
            <form class="auth-form" id="form-login" novalidate>
                <label for="login-usuario">Usuario
                    <input type="text" id="login-usuario" name="usuario" placeholder="Tu usuario" autocomplete="username" required>
                </label>

                <label for="login-contrasena">Contraseña
                    <input type="password" id="login-contrasena" name="contrasena" placeholder="Tu contraseña" autocomplete="current-password" required>
                </label>

                <button type="submit" class="btn-enviar"><i class="bx bx-log-in"></i> Entrar</button>
                <p class="contacto-estado" role="status"></p>
            </form>

            <!-- formulario de registro -->
            <form class="auth-form" id="form-registro" hidden novalidate>
                <label for="reg-nombre">Nombre completo
                    <input type="text" id="reg-nombre" name="nombre" placeholder="Tu nombre completo" autocomplete="name" maxlength="100" required>
                </label>

                <label for="reg-usuario">Usuario
                    <input type="text" id="reg-usuario" name="usuario" placeholder="Letras, números, . - _" autocomplete="username" maxlength="100" pattern="[A-Za-z0-9._\-]{3,100}" required>
                </label>

                <label for="reg-contrasena">Contraseña
                    <input type="password" id="reg-contrasena" name="contrasena" placeholder="Mínimo 6 caracteres" autocomplete="new-password" required>
                </label>

                <label for="reg-repetir">Repetir contraseña
                    <input type="password" id="reg-repetir" name="repetir" placeholder="Repite tu contraseña" autocomplete="new-password" required>
                </label>

                <button type="submit" class="btn-enviar"><i class="bx bx-user-plus"></i> Crear cuenta</button>
                <p class="contacto-estado" role="status"></p>
            </form>

            <!-- panel cuando ya hay sesión iniciada -->
            <div class="auth-sesion" id="vista-sesion" hidden>
                <i class="bx bx-user-circle"></i>
                <h3>Hola, <span id="sesion-nombre"><?= $nombre ?></span></h3>
                <p id="sesion-usuario">@<?= $usuario ?><?= $esAdmin ? ' · Administrador' : '' ?></p>
                <?php if ($esAdmin): ?>
                    <!-- solo los administradores ven el acceso al panel -->
                    <a href="admin/" class="btn-enviar" style="text-decoration: none;"><i class="bx bx-shield-quarter"></i> Panel de administrador</a>
                <?php endif; ?>
                <button type="button" class="btn-enviar" id="btn-salir"><i class="bx bx-log-out"></i> Cerrar sesión</button>
            </div>

        </div>
    </div>

    <script src="JS/script.js"></script>
    <script src="JS/habilidades.js"></script>
    <script src="JS/contacto.js?v=3"></script>
    <script src="JS/Cv.js"></script>
    <script src="JS/auth.js"></script>

</body>

</html>