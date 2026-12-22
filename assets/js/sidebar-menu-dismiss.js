(function () {
    'use strict';

    function inicializar() {
        const sidebar = document.getElementById('accordionSidebar');
        if (!sidebar) return;

        function panelesAbiertos() {
            return Array.from(sidebar.querySelectorAll('.collapse.show'));
        }

        function disparadorDe(panel) {
            if (!panel.id) return null;
            return sidebar.querySelector('[data-toggle="collapse"][aria-controls="' + panel.id + '"]');
        }

        function cerrarPanel(panel) {
            const $ = window.jQuery;
            if ($ && $.fn && typeof $.fn.collapse === 'function') {
                $(panel).collapse('hide');
                return;
            }

            panel.classList.remove('show');
            const disparador = disparadorDe(panel);
            if (disparador) {
                disparador.classList.add('collapsed');
                disparador.setAttribute('aria-expanded', 'false');
            }
        }

        function cerrarAbiertos(devolverFoco) {
            const abiertos = panelesAbiertos();
            if (!abiertos.length) return;

            // El primer panel corresponde al nivel principal; los anidados se
            // cierran también, empezando por el más profundo.
            const foco = disparadorDe(abiertos[0]);
            abiertos.slice().reverse().forEach(cerrarPanel);
            if (devolverFoco && foco) foco.focus();
        }

        function normalizarPanelPrincipal() {
            const principales = Array.from(sidebar.children)
                .filter(function (elemento) {
                    return elemento.classList && elemento.classList.contains('nav-item');
                })
                .map(function (item) {
                    return Array.from(item.children).find(function (elemento) {
                        return elemento.classList
                            && elemento.classList.contains('collapse')
                            && elemento.classList.contains('show');
                    });
                })
                .filter(Boolean);

            if (principales.length < 2) return;

            const panelActivo = principales.find(function (panel) {
                return panel.parentElement && panel.parentElement.classList.contains('active');
            }) || principales[0];

            principales.forEach(function (panel) {
                if (panel !== panelActivo) cerrarPanel(panel);
            });
        }

        normalizarPanelPrincipal();

        document.addEventListener('click', function (event) {
            if (!sidebar.contains(event.target)) {
                cerrarAbiertos(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape' || !panelesAbiertos().length) return;
            event.preventDefault();
            cerrarAbiertos(true);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializar, { once: true });
    } else {
        inicializar();
    }
})();
