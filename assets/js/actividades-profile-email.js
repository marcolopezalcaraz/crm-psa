(function () {
    'use strict';

    const campoCc = document.getElementById('email_cc_enviar');
    const modal = $('#modalEnviarActividadesEmail');
    if (!campoCc || !modal.length) return;

    function agregarCopia(correo) {
        const destinatarios = campoCc.value
            .split(',')
            .map(function (valor) { return valor.trim(); })
            .filter(Boolean);
        const yaExiste = destinatarios.some(function (valor) {
            return valor.toLowerCase() === correo.toLowerCase();
        });
        if (!yaExiste) destinatarios.push(correo);
        campoCc.value = destinatarios.join(', ');
        campoCc.focus();
    }

    document.querySelectorAll('.btn-agregar-email-cc').forEach(function (boton) {
        boton.addEventListener('click', function () {
            agregarCopia(String(boton.dataset.email || ''));
        });
    });

    modal.on('show.bs.modal', function () {
        campoCc.value = '';
    });
})();
