(function (window) {
    'use strict';

    function minutos(valor) {
        if (!/^\d{2}:\d{2}$/.test(valor || '')) return null;
        const partes = valor.split(':').map(Number);
        return partes[0] * 60 + partes[1];
    }

    function validar(fecha, inicio, fin) {
        const desde = minutos(inicio);
        const hasta = minutos(fin);
        if (desde === null || hasta === null) return {valido: true, mensaje: ''};
        if (hasta <= desde) return {valido: false, mensaje: 'La hora de fin debe ser posterior a la hora de inicio.'};

        const dia = fecha ? new Date(fecha + 'T12:00:00').getDay() : null;
        if (dia === 0 || dia === 6) {
            return desde < 480
                ? {valido: false, mensaje: 'Los fines de semana no se pueden registrar horas antes de las 08:00.'}
                : {valido: true, mensaje: ''};
        }

        const limiteExtra = 17 * 60 + 31;
        const inicioExtra = desde >= limiteExtra;
        const finExtra = hasta >= limiteExtra;
        if (inicioExtra !== finExtra) {
            return {valido: false, mensaje: 'El horario mezcla horas normales y extras. Para horas extras, inicio y fin deben estar desde las 17:31.'};
        }
        return {valido: true, mensaje: ''};
    }

    function calcular(fecha, inicio, fin) {
        const desde = minutos(inicio);
        const hasta = minutos(fin);
        if (desde === null || hasta === null || hasta <= desde || !fecha) return null;
        const dia = new Date(fecha + 'T12:00:00').getDay();
        let normales = 0;
        let extras = 0;
        if (dia === 0 || dia === 6) {
            extras = Math.max(0, hasta - Math.max(desde, 480));
        } else {
            const limiteExtra = 17 * 60 + 31;
            normales = Math.max(0, Math.min(hasta, limiteExtra) - desde);
            extras = Math.max(0, hasta - Math.max(desde, limiteExtra));
        }
        return {normales, extras};
    }

    function formatear(totalMinutos) {
        const horas = Math.floor(totalMinutos / 60);
        const minutosRestantes = totalMinutos % 60;
        return horas + 'h ' + minutosRestantes + 'm';
    }

    function integrar(fechaInput, inicioInput, finInput) {
        if (!fechaInput || !inicioInput || !finInput) return function () { return true; };
        let feedback = finInput.parentElement.querySelector('.actividad-horario-error');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback actividad-horario-error';
            finInput.parentElement.appendChild(feedback);
        }
        let preview = finInput.closest('.row')?.nextElementSibling;
        if (!preview || !preview.classList.contains('actividad-horario-preview')) {
            preview = document.createElement('div');
            preview.className = 'actividad-horario-preview alert alert-info py-2 px-3 mb-3';
            preview.style.display = 'none';
            finInput.closest('.row')?.insertAdjacentElement('afterend', preview);
        }
        const ejecutar = function () {
            const resultado = validar(fechaInput.value, inicioInput.value, finInput.value);
            [inicioInput, finInput].forEach(input => input.classList.toggle('is-invalid', !resultado.valido));
            feedback.textContent = resultado.mensaje;
            feedback.style.display = resultado.valido ? 'none' : 'block';
            const calculo = resultado.valido ? calcular(fechaInput.value, inicioInput.value, finInput.value) : null;
            if (calculo && (calculo.normales > 0 || calculo.extras > 0)) {
                const partes = [];
                if (calculo.normales > 0) partes.push('<strong>' + formatear(calculo.normales) + '</strong> normales');
                if (calculo.extras > 0) partes.push('<strong>' + formatear(calculo.extras) + '</strong> extras');
                preview.className = 'actividad-horario-preview alert ' + (calculo.extras > 0 ? 'alert-warning' : 'alert-info') + ' py-2 px-3 mb-3';
                preview.innerHTML = '<i class="fas fa-clock mr-1"></i> Serán: ' + partes.join(' + ');
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
                preview.textContent = '';
            }
            return resultado.valido;
        };
        [fechaInput, inicioInput, finInput].forEach(input => {
            input.addEventListener('input', ejecutar);
            input.addEventListener('change', ejecutar);
        });
        return ejecutar;
    }

    window.ActividadHorario = {validar, calcular, integrar};
})(window);
