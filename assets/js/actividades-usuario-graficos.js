(function () {
    'use strict';
    const fuente = document.getElementById('actividadesUsuarioDatos');
    if (!fuente || typeof Chart === 'undefined') return;

    const datos = JSON.parse(fuente.textContent || '{}');
    const colores = ['#00afd3','#324693','#9a3597','#eb9326','#00aeab'];
    const formatoNumero = new Intl.NumberFormat('es-PY', {maximumFractionDigits: 1});

    function escaparHtml(valor) {
        return String(valor ?? '').replace(/[&<>'"]/g, caracter => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[caracter]));
    }

    function envolverEtiqueta(valor, limite = 24) {
        const texto = String(valor || 'Sin nombre');
        if (texto.length <= limite) return texto;
        const palabras = texto.split(/\s+/);
        const lineas = [''];
        palabras.forEach(palabra => {
            const ultima = lineas.length - 1;
            if ((lineas[ultima] + ' ' + palabra).trim().length <= limite || lineas.length >= 2) lineas[ultima] = (lineas[ultima] + ' ' + palabra).trim();
            else lineas.push(palabra);
        });
        if (lineas[1] && lineas[1].length > limite + 5) lineas[1] = lineas[1].slice(0, limite + 2) + '…';
        return lineas;
    }

    function mostrarSinDatos(canvas) {
        canvas.style.display = 'none';
        const mensaje = document.createElement('div');
        mensaje.className = 'chart-user-empty';
        mensaje.innerHTML = '<i class="fas fa-chart-bar mr-2"></i>Sin datos para el período seleccionado';
        canvas.parentElement.appendChild(mensaje);
    }

    function barrasHorizontales(id, elementos, etiqueta, valor, unidad, enteros = false) {
        const canvas = document.getElementById(id);
        if (!canvas) return;
        if (!Array.isArray(elementos) || !elementos.length) { mostrarSinDatos(canvas); return; }
        const etiquetas = elementos.map(x => String(etiqueta(x) || 'Sin nombre'));
        const valores = elementos.map(x => Number(valor(x)) || 0);
        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {labels: etiquetas, datasets: [{label: unidad, data: valores, backgroundColor: elementos.map((_, i) => colores[i % colores.length] + 'D9'), borderColor: elementos.map((_, i) => colores[i % colores.length]), borderWidth: 1, borderRadius: 6, borderSkipped: false, maxBarThickness: 34}]},
            options: {
                indexAxis: 'y', responsive: true, maintainAspectRatio: false, layout: {padding: {right: 16}},
                plugins: {legend: {display: false}, tooltip: {callbacks: {label: c => `${unidad}: ${formatoNumero.format(c.parsed.x)}${unidad === 'Horas' ? ' h' : ''}`}}},
                scales: {
                    x: {beginAtZero: true, grace: '12%', grid: {color: 'rgba(37,41,81,.08)'}, ticks: enteros ? {precision: 0, stepSize: 1} : {callback: v => formatoNumero.format(v) + ' h'}},
                    y: {grid: {display: false}, ticks: {color: '#4b5563', font: {size: 11, weight: '600'}, callback: function(v){return envolverEtiqueta(this.getLabelForValue(v));}}}
                }
            }
        });
    }

    barrasHorizontales('topActividadesChart', datos.topActividades, x => x.actividad, x => x.cantidad, 'Actividades', true);
    barrasHorizontales('topClientesChart', datos.topClientes, x => x.cliente, x => x.cantidad, 'Atenciones', true);
    barrasHorizontales('horasClienteChart', datos.horasCliente, x => x.cliente, x => x.horas, 'Horas');

    const tiposCanvas = document.getElementById('actividadesTipoChart');
    if (tiposCanvas) {
        if (!Array.isArray(datos.actividadesTipo) || !datos.actividadesTipo.length) mostrarSinDatos(tiposCanvas);
        else new Chart(tiposCanvas.getContext('2d'), {
            type: 'doughnut',
            data: {labels: datos.actividadesTipo.map(x => x.actividad), datasets: [{data: datos.actividadesTipo.map(x => Number(x.cantidad) || 0), backgroundColor: datos.actividadesTipo.map((_, i) => colores[i % colores.length]), borderWidth: 3, borderColor: '#fff', hoverOffset: 5}]},
            options: {responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: {legend: {position: 'bottom', labels: {padding: 16, usePointStyle: true, boxWidth: 8}}, tooltip: {callbacks: {label: c => `${c.label}: ${formatoNumero.format(c.parsed)}`}}}}
        });
    }

    const dias = Array.isArray(datos.totalDias) ? datos.totalDias : [];
    const sinRegistro = Array.isArray(datos.diasSinRegistros) ? datos.diasSinRegistros : [];
    const info = Array.isArray(datos.diasInfo) ? datos.diasInfo : [];
    const mesActual = /^\d{4}-\d{2}$/.test(datos.mesActual || '') ? datos.mesActual : new Date().toISOString().slice(0, 7);
    const fechaHoy = /^\d{4}-\d{2}-\d{2}$/.test(datos.fechaHoy || '') ? datos.fechaHoy : new Date().toISOString().slice(0, 10);
    const estado = dias.map((dia, i) => {
        const detalle = info[i] || {tipo:'laboral', color:'#f6c23e', emoji:'', tooltip:'Día laboral'};
        if (!sinRegistro.includes(dia)) return {color:'#1cc88a', emoji:'✓', tooltip:'Día con registro', tipo:'con_registro'};
        if (detalle.tipo === 'feriado' || detalle.tipo === 'fin_semana') return {color:detalle.color, emoji:detalle.emoji || '', tooltip:detalle.tooltip, tipo:detalle.tipo};
        if (`${mesActual}-${dia}` > fechaHoy) return {color:'#f1f3f7', emoji:'', tooltip:'Día futuro', tipo:'futuro'};
        if (`${mesActual}-${dia}` <= fechaHoy) return {color:'#e74a3b', emoji:'', tooltip:'Día laboral pasado sin registro', tipo:'laboral_pasado'};
        return {color:detalle.color, emoji:detalle.emoji || '', tooltip:detalle.tooltip, tipo:detalle.tipo};
    });

    const calendario = document.getElementById('calendarioRegistros');
    if (calendario && dias.length) {
        const [anio, mes] = mesActual.split('-').map(Number);
        const inicioLunes = (new Date(anio, mes - 1, 1).getDay() + 6) % 7;
        const encabezados = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        const celdasVacias = Array.from({length: inicioLunes}, () => '<div class="user-calendar-day user-calendar-day--empty" aria-hidden="true"></div>').join('');
        const celdasDias = dias.map((dia, i) => {
            const item = estado[i];
            const fecha = `${mesActual}-${dia}`;
            const esHoy = fecha === fechaHoy ? ' is-today' : '';
            const detalleSeguro = escaparHtml(item.tooltip);
            const estadoSeguro = escaparHtml(item.emoji || item.tooltip);
            return `<div class="user-calendar-day user-calendar-day--${item.tipo}${esHoy}" title="${detalleSeguro}" aria-label="Día ${Number(dia)}: ${detalleSeguro}"><span class="user-calendar-day__number">${Number(dia)}</span><span class="user-calendar-day__status">${estadoSeguro}</span></div>`;
        }).join('');
        calendario.innerHTML = `<div class="user-calendar-weekdays">${encabezados.map(dia => `<div>${dia}</div>`).join('')}</div><div class="user-calendar-grid">${celdasVacias}${celdasDias}</div><div class="user-calendar-legend" aria-label="Referencias"><span><i class="is-recorded"></i>Con registro</span><span><i class="is-missing"></i>Sin registro</span><span><i class="is-weekend"></i>Fin de semana</span><span><i class="is-holiday"></i>Feriado</span><span><i class="is-future"></i>Futuro</span><span><i class="is-today"></i>Hoy</span></div>`;
    }

    const resumen = document.getElementById('diasSinRegistrosStats');
    if (resumen) {
        const contar = tipo => estado.filter(x => x.tipo === tipo).length;
        resumen.innerHTML = `<div class="row text-center"><div class="user-calendar-stat col-6 col-md-3"><small class="text-muted">Feriados</small><br><strong style="color:#1e3a8a">${contar('feriado')}</strong></div><div class="user-calendar-stat col-6 col-md-3"><small class="text-muted">Fines de semana</small><br><strong class="text-info">${contar('fin_semana')}</strong></div><div class="user-calendar-stat col-6 col-md-3"><small class="text-muted">Sin registro</small><br><strong class="text-danger">${contar('laboral_pasado')}</strong></div><div class="user-calendar-stat col-6 col-md-3"><small class="text-muted">Con registro</small><br><strong class="text-success">${contar('con_registro')}</strong></div></div>`;
    }
})();
