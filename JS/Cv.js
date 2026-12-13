// =====================================================
// VISOR DEL CV
// Al pulsar el botón "CV" se abre una ventana con el PDF
// y un botón para descargarlo.
// =====================================================
document.addEventListener('DOMContentLoaded', () => {
    const RUTA_CV = 'php/descargar.php?archivo=CV_Manuel_David.pdf&modo=ver'; // el PDF del CV (pasa por PHP, que revisa la sesión)

    const boton = document.getElementById('btn-cv');      // botón "CV"
    const modal = document.getElementById('cv-modal');    // ventana
    const visor = document.getElementById('cv-visor');    // iframe donde se ve el PDF
    const cerrar = document.getElementById('cv-cerrar');  // botón "×"

    // si no hay sesión, la ventana del CV no existe en la página
    // y el botón abre el login (eso lo hace auth.js), así que aquí se termina
    if (!modal) return;

    // Abrir: carga el PDF y muestra la ventana
    function abrir() {
        visor.src = RUTA_CV;
        modal.classList.add('abierto');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden'; // evita scroll de la página de fondo
    }

    // Cerrar: oculta la ventana y descarga el PDF de memoria
    function cerrarModal() {
        modal.classList.remove('abierto');
        modal.setAttribute('aria-hidden', 'true');
        visor.removeAttribute('src');
        document.body.style.overflow = '';
    }

    boton.addEventListener('click', abrir);
    cerrar.addEventListener('click', cerrarModal);

    // Cerrar al hacer clic fuera de la caja (en el fondo oscuro)
    modal.addEventListener('click', (e) => {
        if (e.target === modal) cerrarModal();
    });

    // Cerrar con la tecla Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('abierto')) cerrarModal();
    });
});