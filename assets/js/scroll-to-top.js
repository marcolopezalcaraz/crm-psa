(function () {
    'use strict';

    function prepararBotones() {
        document.querySelectorAll('.scroll-to-top').forEach(function (boton) {
            if (!boton.hasAttribute('aria-label')) {
                boton.setAttribute('aria-label', 'Volver al inicio de la página');
            }
            if (!boton.hasAttribute('title')) {
                boton.setAttribute('title', 'Volver arriba');
            }
        });
    }

    // Se usa captura para adelantarse al controlador heredado de SB Admin,
    // que falla cuando la página no contiene un elemento #page-top.
    document.addEventListener('click', function (event) {
        const boton = event.target.closest('.scroll-to-top');
        if (!boton) return;

        event.preventDefault();
        event.stopImmediatePropagation();
        const reducirMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({
            top: 0,
            left: 0,
            behavior: reducirMovimiento ? 'auto' : 'smooth'
        });
    }, true);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', prepararBotones, { once: true });
    } else {
        prepararBotones();
    }
})();
