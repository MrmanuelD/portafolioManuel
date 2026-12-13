/* Barras de habilidades: se llenan cada vez que entran en pantalla
   y se reinician al salir, así se vuelven a animar al regresar.
   Es independiente de script.js, no necesita modificarlo. */
(function () {
    var habilidades = document.querySelectorAll('.habilidad');
    if (!habilidades.length) return;

    var sinMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var DURACION = 1800; // ms, igual que el transition del css

    // Si el navegador no soporta IntersectionObserver, no se oculta nada
    if (!('IntersectionObserver' in window)) return;

    // Con esta clase el css deja las barras vacías al inicio
    document.documentElement.classList.add('barras-js');

    // Guarda el estado de cada habilidad (meta, temporizador, animación)
    var estado = new WeakMap();

    habilidades.forEach(function (hab) {
        var pct = hab.querySelector('.habilidad-pct');
        estado.set(hab, {
            pct: pct,
            meta: parseInt(pct.textContent, 10), // lee el número del HTML
            espera: null,
            cuadro: null
        });
    });

    // Cuenta el número de 0 hasta el porcentaje mientras la barra se llena
    function contar(e, retraso) {
        if (sinMovimiento) { e.pct.textContent = e.meta + '%'; return; }
        e.pct.textContent = '0%';
        var inicio = null;
        function paso(t) {
            if (inicio === null) inicio = t;
            var avance = Math.min((t - inicio) / DURACION, 1);
            var suave = 1 - Math.pow(1 - avance, 3); // frena al final
            e.pct.textContent = Math.round(e.meta * suave) + '%';
            if (avance < 1) e.cuadro = requestAnimationFrame(paso);
        }
        e.espera = setTimeout(function () { e.cuadro = requestAnimationFrame(paso); }, retraso);
    }

    function llenar(hab) {
        var e = estado.get(hab);
        if (hab.classList.contains('llena')) return;
        var retraso = (parseFloat(getComputedStyle(hab).getPropertyValue('--retraso')) || 0) * 1000 + 200;
        hab.classList.add('llena');
        contar(e, retraso);
    }

    // Vuelve a dejar la barra vacía de golpe (ya no se ve, así que no se nota)
    function reiniciar(hab) {
        var e = estado.get(hab);
        clearTimeout(e.espera);
        cancelAnimationFrame(e.cuadro);
        hab.classList.add('reiniciar');      // quita el transition
        hab.classList.remove('llena');
        void hab.offsetWidth;                // aplica el cambio ya
        hab.classList.remove('reiniciar');   // regresa el transition
        e.pct.textContent = e.meta + '%';
    }

    var observador = new IntersectionObserver(function (entradas) {
        entradas.forEach(function (entrada) {
            if (!entrada.isIntersecting) {
                reiniciar(entrada.target);          // salió por completo
            } else if (entrada.intersectionRatio >= 0.4) {
                llenar(entrada.target);             // entró lo suficiente
            }
        });
    }, { threshold: [0, 0.4] });

    habilidades.forEach(function (hab) { observador.observe(hab); });
})();