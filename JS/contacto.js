// =====================================================
// FORMULARIO DE CONTACTO
// Envía los mensajes a mi correo usando FormSubmit
// (servicio gratuito, no necesita servidor propio).
//
// Antes usaba Web3Forms, pero Web3Forms bloquea los envíos
// que vienen de dominios de hosting gratuito como
// infinityfreeapp.com, así que en producción no funcionaba.
// =====================================================

// correo al que llegan los mensajes
// (la primera vez FormSubmit manda un correo para activar el formulario)
const CORREO_DESTINO = 'manueldavidmercadomendivil@gmail.com';
const URL_ENVIO = 'https://formsubmit.co/ajax/' + CORREO_DESTINO;

// Esperamos a que todo el HTML esté cargado antes de buscar elementos
document.addEventListener('DOMContentLoaded', () => {

    // Guardamos referencias a los elementos que vamos a usar
    const form = document.getElementById('form-contacto');           // el formulario
    const estado = document.getElementById('contacto-estado');       // <p> donde mostramos mensajes
    const boton = form.querySelector('.btn-enviar');                 // botón "Enviar"

    // Cuando el usuario presiona "Enviar"...
    form.addEventListener('submit', async (e) => {

        // Evita que la página se recargue (comportamiento normal de un form)
        e.preventDefault();

        // Validación: revisa los atributos "required" y el formato del email
        if (!form.checkValidity()) {
            estado.textContent = 'Por favor completa todos los campos con datos válidos.';
            return; // detenemos aquí, no se envía nada
        }

        // Armamos el paquete de datos que se enviará a FormSubmit
        const datos = {
            _subject: 'Portafolio: ' + form.asunto.value,  // asunto que verás en tu correo
            _template: 'table',                            // el correo llega en forma de tabla
            _captcha: 'false',                             // sin captcha (el envío es por JavaScript)
            nombre: form.nombre.value,                     // nombre del visitante
            email: form.email.value,                       // correo del visitante (para responderle)
            asunto: form.asunto.value,
            mensaje: form.mensaje.value                    // el mensaje
        };

        // Desactivamos el botón para evitar envíos dobles y avisamos al usuario
        boton.disabled = true;
        estado.textContent = 'Enviando...';

        try {
            // Enviamos los datos a FormSubmit por internet (petición POST en formato JSON)
            const respuesta = await fetch(URL_ENVIO, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(datos)
            });

            // Leemos la respuesta del servicio
            const resultado = await respuesta.json();
            console.log('Respuesta de FormSubmit:', respuesta.status, resultado);

            // FormSubmit contesta success como texto ("true") o como booleano
            if (resultado.success === true || resultado.success === 'true') {
                estado.textContent = '¡Mensaje enviado! Te responderé pronto.';
                form.reset();
            } else {
                // el servicio respondió, pero no aceptó el envío; mostramos el motivo
                estado.textContent = 'No se pudo enviar: ' + (resultado.message || ('error ' + respuesta.status));
            }

        } catch (error) {
            // Falló la conexión (sin internet, bloqueo del navegador, etc.)
            console.error('Error al enviar el formulario:', error);
            estado.textContent = 'Error de conexión. Inténtalo más tarde.';

        } finally {
            // Pase lo que pase, volvemos a activar el botón
            boton.disabled = false;
        }
    });
});
