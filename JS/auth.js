// =====================================================
// LOGIN Y REGISTRO
// Controla la ventana de "Iniciar sesión" y "Registrarme".
// Manda los datos a los archivos PHP, que son los que
// guardan y revisan los usuarios en la base de datos.
// Cuando el usuario entra o sale, la página se recarga
// para que se muestren u oculten las Actividades y el CV.
// =====================================================
document.addEventListener('DOMContentLoaded', () => {

    // saber si hay sesión iniciada
    // PHP pone data-sesion="1" en el <body> cuando el usuario ya entró
    const haySesion = document.body.dataset.sesion === '1';

    // elementos de la página que vamos a usar
    const btnCuenta = document.getElementById('btn-cuenta');       // botón "Iniciar sesión" del menú
    const navMenu = document.getElementById('nav-menu');           // menú (para cerrarlo en celular)
    const modal = document.getElementById('auth-modal');           // la ventana completa
    const btnCerrar = document.getElementById('auth-cerrar');      // botón "×" para cerrar
    const tabs = document.getElementById('auth-tabs');             // pestañas de login y registro
    const aviso = document.getElementById('auth-aviso');           // mensaje de "inicia sesión para ver..."
    const formLogin = document.getElementById('form-login');       // formulario de iniciar sesión
    const formRegistro = document.getElementById('form-registro'); // formulario de registro
    const vistaSesion = document.getElementById('vista-sesion');   // panel que sale cuando ya hay sesión
    const btnSalir = document.getElementById('btn-salir');         // botón "Cerrar sesión"

    // ---------- comunicación con PHP ----------

    // manda los datos del formulario a un archivo PHP y regresa lo que contestó
    // la respuesta trae { ok: true/false, mensaje: "..." }
    async function enviar(url, datos) {
        try {
            const respuesta = await fetch(url, {
                method: 'POST',              // los datos van ocultos, no en la dirección
                body: datos,                 // los datos del formulario
                credentials: 'same-origin'   // manda la cookie de sesión
            });
            return await respuesta.json();   // convierte la respuesta de PHP a objeto
        } catch (error) {
            // si no hay conexión con el servidor regresa un mensaje de error
            return { ok: false, mensaje: 'No se pudo conectar con el servidor. Revisa que Laragon esté encendido.' };
        }
    }

    // ---------- interfaz ----------

    // muestra un mensaje abajo del formulario
    // si esError es true, el mensaje sale en rojo
    function mensaje(form, texto, esError) {
        const p = form.querySelector('.contacto-estado');
        p.textContent = texto;
        p.classList.toggle('auth-error', Boolean(esError));
    }

    // cambia lo que se ve en la ventana: "login", "registro" o "sesion"
    function mostrarVista(nombre) {
        formLogin.hidden = nombre !== 'login';
        formRegistro.hidden = nombre !== 'registro';
        vistaSesion.hidden = nombre !== 'sesion';
        tabs.hidden = nombre === 'sesion'; // con sesión iniciada no se necesitan las pestañas

        // marca la pestaña que está activa
        tabs.querySelectorAll('.auth-tab').forEach((t) => {
            t.classList.toggle('activo', t.dataset.vista === nombre);
        });

        // pone el cursor en el primer campo para escribir directo
        if (nombre !== 'sesion') {
            (nombre === 'login' ? formLogin : formRegistro).querySelector('input').focus();
        }
    }

    // abre la ventana
    // textoAviso es opcional: es el mensaje que sale arriba (por ejemplo "Inicia sesión para ver mi CV")
    function abrir(textoAviso) {
        navMenu.classList.remove('active'); // cierra el menú del celular si estaba abierto

        // muestra el aviso solo si hay texto
        aviso.textContent = typeof textoAviso === 'string' ? textoAviso : '';
        aviso.hidden = !aviso.textContent;

        // si ya hay sesión muestra el panel del usuario, si no, el login
        mostrarVista(haySesion ? 'sesion' : 'login');

        modal.classList.add('abierto');             // hace visible la ventana
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';    // evita que la página de atrás se mueva
    }

    // cierra la ventana y limpia los formularios
    function cerrar() {
        modal.classList.remove('abierto');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        formLogin.reset();
        formRegistro.reset();
        mensaje(formLogin, '');
        mensaje(formRegistro, '');
    }

    // desactiva el botón mientras PHP contesta, para que no se envíe dos veces
    function ocupado(form, si) {
        form.querySelector('button[type="submit"]').disabled = si;
    }

    // ---------- eventos ----------

    btnCuenta.addEventListener('click', () => abrir()); // abrir con el botón del menú
    btnCerrar.addEventListener('click', cerrar);         // cerrar con la "×"

    // los elementos bloqueados (botón CV y aviso de Actividades) tienen data-requiere-sesion
    // al darles clic se abre el login con el mensaje que traen
    document.querySelectorAll('[data-requiere-sesion]').forEach((el) => {
        el.addEventListener('click', () => abrir(el.dataset.requiereSesion));
    });

    // si se intentó abrir el panel (admin/) sin ser administrador, PHP manda aquí con ?acceso=admin
    // se abre la ventana de login y, al entrar como administrador, se regresa al panel
    const vieneDelPanel = new URLSearchParams(location.search).get('acceso') === 'admin';
    if (vieneDelPanel) {
        history.replaceState(null, '', location.pathname); // quita el ?acceso=admin de la dirección
        abrir(haySesion
            ? 'Tu cuenta no tiene permisos de administrador.'
            : 'Inicia sesión con una cuenta de administrador para entrar al panel.');
    }

    // cerrar si se da clic en el fondo oscuro
    modal.addEventListener('click', (e) => {
        if (e.target === modal) cerrar();
    });

    // cerrar con la tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('abierto')) cerrar();
    });

    // cambiar entre las pestañas "Iniciar sesión" y "Registrarme"
    tabs.addEventListener('click', (e) => {
        const tab = e.target.closest('.auth-tab');
        if (tab) mostrarVista(tab.dataset.vista);
    });

    // ----- REGISTRO -----
    formRegistro.addEventListener('submit', async (e) => {
        e.preventDefault(); // evita que la página se recargue al enviar

        // leer lo que escribió el usuario
        const nombre = formRegistro.elements.nombre.value.trim();
        const usuario = formRegistro.elements.usuario.value.trim();
        const contrasena = formRegistro.elements.contrasena.value;
        const repetir = formRegistro.elements.repetir.value;

        // revisar los datos antes de mandarlos (PHP también los revisa)
        if (!nombre) {
            mensaje(formRegistro, 'Escribe tu nombre completo.', true);
            return;
        }
        // el usuario: de 3 a 100 caracteres, solo letras, números, punto, guion y guion bajo
        if (!/^[A-Za-z0-9._-]{3,100}$/.test(usuario)) {
            mensaje(formRegistro, 'El usuario debe tener de 3 a 100 caracteres: letras, números, punto, guion o guion bajo.', true);
            return;
        }
        if (contrasena.length < 6) {
            mensaje(formRegistro, 'La contraseña debe tener al menos 6 caracteres.', true);
            return;
        }
        if (contrasena !== repetir) {
            mensaje(formRegistro, 'Las contraseñas no coinciden.', true);
            return;
        }

        ocupado(formRegistro, true);
        mensaje(formRegistro, 'Creando cuenta...');

        // mandar los datos a registro.php y mostrar lo que contestó
        const r = await enviar('php/registro.php', new FormData(formRegistro));
        mensaje(formRegistro, r.mensaje, !r.ok);

        if (r.ok) {
            location.reload(); // recarga para que PHP desbloquee las Actividades y el CV
        } else {
            ocupado(formRegistro, false); // vuelve a activar el botón para intentar otra vez
        }
    });

    // ----- LOGIN -----
    formLogin.addEventListener('submit', async (e) => {
        e.preventDefault(); // evita que la página se recargue al enviar

        // los dos campos son obligatorios
        if (!formLogin.elements.usuario.value.trim() || !formLogin.elements.contrasena.value) {
            mensaje(formLogin, 'Escribe tu usuario y tu contraseña.', true);
            return;
        }

        ocupado(formLogin, true);
        mensaje(formLogin, 'Entrando...');

        // mandar los datos a login.php y mostrar lo que contestó
        const r = await enviar('php/login.php', new FormData(formLogin));
        mensaje(formLogin, r.mensaje, !r.ok);

        if (r.ok && r.admin && vieneDelPanel) {
            location.href = 'admin/'; // venía del panel y es administrador: lo regresa al panel
        } else if (r.ok) {
            location.reload(); // recarga para que PHP desbloquee las Actividades y el CV
        } else {
            ocupado(formLogin, false);
        }
    });

    // ----- CERRAR SESIÓN -----
    btnSalir.addEventListener('click', async () => {
        btnSalir.disabled = true;
        await enviar('php/cerrarcesion.php', new FormData()); // borra la sesión en PHP
        location.reload(); // recarga para que se vuelvan a bloquear las Actividades y el CV
    });
});
