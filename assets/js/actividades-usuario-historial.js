(function () {
    'use strict';
    const node = document.getElementById('usuario-historial-config');
    if (!node || typeof Chart === 'undefined') return;
    let config;
    try { config = JSON.parse(node.textContent || '{}'); } catch (error) { return; }
    const colors = ['#00aed2', '#324693', '#945295', '#eb9326', '#939598', '#00b9b1'];
    const colorArray = length => Array.from({ length }, (_, index) => colors[index % colors.length]);
    const canvas = id => document.getElementById(id);
    const escapeHtml = value => String(value ?? '').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[character]));

    function bar(id, rows, labelKey, valueKey, label) {
        const target = canvas(id);
        if (!target || !rows || !rows.length) return;
        new Chart(target.getContext('2d'), {
            type: 'bar',
            data: { labels: rows.map(row => row[labelKey]), datasets: [{ label, data: rows.map(row => row[valueKey]), backgroundColor: colorArray(rows.length), borderColor: colorArray(rows.length), borderWidth: 1, borderRadius: 5, maxBarThickness: 38 }] },
            options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: context => `${label}: ${context.parsed.x}` } } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } } }
        });
    }

    const trends = config.tendencias || [];
    if (canvas('tendenciasPersonalesChart') && trends.length) {
        new Chart(canvas('tendenciasPersonalesChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: trends.map(item => new Date(`${item.mes}-01`).toLocaleDateString('es-ES', { month: 'short', year: '2-digit' })),
                datasets: [
                    { label: 'Mis Horas', data: trends.map(item => item.total_horas || 0), borderColor: colors[0], backgroundColor: 'rgba(0,174,210,.1)', borderWidth: 3, fill: true, tension: .4 },
                    { label: 'Mis Actividades', data: trends.map(item => item.total_actividades || 0), borderColor: colors[1], backgroundColor: 'rgba(50,70,147,.1)', borderWidth: 3, fill: true, tension: .4 },
                    { label: 'Mis Clientes', data: trends.map(item => item.total_clientes || 0), borderColor: colors[2], backgroundColor: 'rgba(148,82,149,.1)', borderWidth: 3, fill: true, tension: .4 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true }, x: {} }, elements: { point: { radius: 4, hoverRadius: 6 } } }
        });
    }

    const days = Array.isArray(config.totalDias) ? config.totalDias : [];
    const missing = Array.isArray(config.diasSinRegistros) ? config.diasSinRegistros : [];
    const dayInfo = Array.isArray(config.diasInfo) ? config.diasInfo : [];
    const selectedMonth = /^\d{4}-\d{2}$/.test(config.mesActual || '') ? config.mesActual : new Date().toISOString().slice(0, 7);
    const today = /^\d{4}-\d{2}-\d{2}$/.test(config.fechaHoy || '') ? config.fechaHoy : new Date().toISOString().slice(0, 10);
    const dayState = days.map((day, index) => {
        const detail = dayInfo[index] || {tipo:'laboral', tooltip:'Día laboral'};
        const date = `${selectedMonth}-${day}`;
        if (!missing.includes(day)) return {type:'con_registro', label:'Con registro'};
        if (detail.tipo === 'feriado') return {type:'feriado', label:detail.tooltip || 'Feriado'};
        if (detail.tipo === 'fin_semana') return {type:'fin_semana', label:'Fin de semana'};
        if (date > today) return {type:'futuro', label:'Día futuro'};
        return {type:'laboral_pasado', label:'Sin registro'};
    });

    const calendar = document.getElementById('historialCalendarioRegistros');
    if (calendar && days.length) {
        const [year, month] = selectedMonth.split('-').map(Number);
        const mondayOffset = (new Date(year, month - 1, 1).getDay() + 6) % 7;
        const weekdays = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
        const emptyCells = Array.from({length:mondayOffset}, () => '<div class="user-calendar-day user-calendar-day--empty" aria-hidden="true"></div>').join('');
        const dayCells = days.map((day, index) => {
            const item = dayState[index];
            const date = `${selectedMonth}-${day}`;
            const current = date === today ? ' is-today' : '';
            const safeLabel = escapeHtml(item.label);
            return `<div class="user-calendar-day user-calendar-day--${item.type}${current}" title="${safeLabel}" aria-label="Día ${Number(day)}: ${safeLabel}"><span class="user-calendar-day__number">${Number(day)}</span><span class="user-calendar-day__status">${safeLabel}</span></div>`;
        }).join('');
        calendar.innerHTML = `<div class="user-calendar-weekdays">${weekdays.map(day => `<div>${day}</div>`).join('')}</div><div class="user-calendar-grid">${emptyCells}${dayCells}</div><div class="user-calendar-legend" aria-label="Referencias"><span><i class="is-recorded"></i>Con registro</span><span><i class="is-missing"></i>Sin registro</span><span><i class="is-weekend"></i>Fin de semana</span><span><i class="is-holiday"></i>Feriado</span><span><i class="is-future"></i>Futuro</span><span><i class="is-today"></i>Hoy</span></div>`;
    }

    const calendarStats = document.getElementById('historialCalendarioStats');
    if (calendarStats) {
        const count = type => dayState.filter(item => item.type === type).length;
        calendarStats.innerHTML = `<div class="row text-center"><div class="col-6 col-md-3"><small>Con registro</small><strong class="text-success">${count('con_registro')}</strong></div><div class="col-6 col-md-3"><small>Sin registro</small><strong class="text-danger">${count('laboral_pasado')}</strong></div><div class="col-6 col-md-3"><small>Fines de semana</small><strong class="text-info">${count('fin_semana')}</strong></div><div class="col-6 col-md-3"><small>Feriados</small><strong class="text-primary">${count('feriado')}</strong></div></div>`;
    }

    if (!config.tieneHistorial) {
        ['topActividadesFiltradoChart', 'topClientesFiltradoChart', 'horasClienteFiltradoChart', 'actividadesTipoFiltradoChart'].forEach(id => {
            const target = canvas(id);
            if (target && target.parentElement) target.parentElement.innerHTML = '<div class="alert alert-info">No hay datos históricos para este mes.</div>';
        });
    } else {
        bar('topActividadesFiltradoChart', config.topActividades, 'actividad', 'cantidad', 'Cantidad');
        bar('topClientesFiltradoChart', config.topClientes, 'cliente', 'cantidad', 'Cantidad');
        bar('horasClienteFiltradoChart', config.horasPorCliente, 'cliente', 'horas', 'Horas');
        const rows = config.actividadesPorTipo || [];
        if (canvas('actividadesTipoFiltradoChart') && rows.length) new Chart(canvas('actividadesTipoFiltradoChart').getContext('2d'), {
            type: 'doughnut', data: { labels: rows.map(row => row.actividad), datasets: [{ data: rows.map(row => row.cantidad), backgroundColor: colorArray(rows.length), borderWidth: 2, borderColor: '#fff' }] },
            options: { responsive: true, maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true, boxWidth: 8 } } } }
        });
    }

    const goals = config.metasHistoricas || [];
    if (canvas('tendenciasMetasChart') && goals.length) {
        const ordered = [...goals].reverse();
        new Chart(canvas('tendenciasMetasChart').getContext('2d'), {
            type: 'line',
            data: { labels: ordered.map(item => new Date(item.anio, item.mes - 1, 1).toLocaleDateString('es-ES', { month: 'short', year: '2-digit' })), datasets: [{ label: 'Porcentaje de Cobertura', data: ordered.map(item => item.porcentaje_cobertura), borderColor: colors[1], backgroundColor: 'rgba(50,70,147,.1)', borderWidth: 3, fill: true, tension: .4, pointBackgroundColor: ordered.map(item => item.meta_alcanzada ? '#28a745' : '#ffc107'), pointBorderColor: colors[1], pointRadius: 6, pointHoverRadius: 8 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' }, tooltip: { callbacks: { label: context => { const goal = ordered[context.dataIndex]; return [`Cobertura: ${goal.porcentaje_cobertura}%`, `Meta: ${goal.meta_mensual}h`, `Alcanzadas: ${goal.horas_alcanzadas}h`, goal.meta_alcanzada ? `Meta alcanzada (+${goal.horas_extra}h extra)` : `Meta no alcanzada (-${goal.horas_faltantes}h faltantes)`]; } } } }, scales: { y: { beginAtZero: true, max: 120, ticks: { callback: value => `${value}%` } }, x: {} }, elements: { point: { radius: 6, hoverRadius: 8 } } }
        });
    }

    const pdfButton = document.getElementById('exportarHistorialPdf');
    if (pdfButton) pdfButton.addEventListener('click', () => {
        if (!window.pdfMake) {
            window.alert('No se pudo cargar el generador de PDF. Recargue la página e intente nuevamente.');
            return;
        }

        const value = number => Number(number || 0).toLocaleString('es-PY', {maximumFractionDigits: 1});
        const monthName = month => ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'][Number(month) - 1] || String(month || '');
        const monthYear = raw => {
            const match = /^(\d{4})-(\d{2})$/.exec(String(raw || ''));
            return match ? `${monthName(match[2])} ${match[1]}` : String(raw || '—');
        };
        const table = (headers, rows, widths) => ({
            table: {headerRows: 1, widths: widths || headers.map(() => '*'), body: [headers.map(text => ({text, style:'tableHeader'})), ...rows]},
            layout: 'lightHorizontalLines',
            margin: [0, 0, 0, 12]
        });
        const section = text => ({text, style:'sectionTitle', margin:[0, 12, 0, 6]});
        const empty = text => ({text, color:'#8490a6', italics:true, margin:[0, 2, 0, 10]});

        const calendarRows = [];
        const [calendarYear, calendarMonth] = selectedMonth.split('-').map(Number);
        const offset = (new Date(calendarYear, calendarMonth - 1, 1).getDay() + 6) % 7;
        const cells = Array.from({length: offset}, () => ({text:'', fillColor:'#ffffff'}));
        days.forEach((day, index) => {
            const item = dayState[index];
            const fills = {con_registro:'#edf9f4', laboral_pasado:'#fff2f1', fin_semana:'#eef9fc', feriado:'#f1f3fb', futuro:'#f8f9fc'};
            cells.push({text:[{text:String(Number(day)), bold:true, color:'#252951'}, {text:`\n${item.label}`, fontSize:7, color:'#667085'}], fillColor:fills[item.type] || '#ffffff', margin:[3,4,3,4]});
        });
        while (cells.length % 7) cells.push({text:'', fillColor:'#ffffff'});
        for (let index = 0; index < cells.length; index += 7) calendarRows.push(cells.slice(index, index + 7));

        const metrics = config.metricasHistoricas || {};
        const currentMetrics = metrics.actual || {};
        const previousMetrics = metrics.previo || {};
        const variation = metrics.variacion || {};
        const selectedGoal = config.metaSeleccionada || null;
        const top5 = Array.isArray(config.historialTop5) ? config.historialTop5 : [];
        const content = [
            {text:'Russell Bedford Paraguay', style:'brand'},
            {text:'Historial de actividad del usuario', style:'title'},
            {columns:[{text:[{text:'Usuario\n', style:'label'}, {text:config.usuarioNombre || '—', style:'value'}]}, {text:[{text:'Mes seleccionado\n', style:'label'}, {text:config.mesEtiqueta || selectedMonth, style:'value'}]}, {text:[{text:'Generado\n', style:'label'}, {text:new Date().toLocaleString('es-PY'), style:'value'}]}], margin:[0,0,0,14]},
            section('Calendario de registros'),
            table(['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'], calendarRows, ['*','*','*','*','*','*','*']),
            {columns:[
                {text:`Con registro\n${dayState.filter(item => item.type === 'con_registro').length}`, style:'metric'},
                {text:`Sin registro\n${dayState.filter(item => item.type === 'laboral_pasado').length}`, style:'metric'},
                {text:`Fines de semana\n${dayState.filter(item => item.type === 'fin_semana').length}`, style:'metric'},
                {text:`Feriados\n${dayState.filter(item => item.type === 'feriado').length}`, style:'metric'}
            ], margin:[0,0,0,8]},
            section('Resumen del mes seleccionado'),
            table(['Indicador','Valor'], [
                ['Horas normales', `${value(config.resumenMes?.horasNormales)} h`],
                ['Horas extras', `${value(config.resumenMes?.horasExtras)} h`],
                ['Meta mensual', selectedGoal ? `${value(selectedGoal.meta_mensual)} h` : 'Sin meta histórica'],
                ['Horas alcanzadas', selectedGoal ? `${value(selectedGoal.horas_alcanzadas)} h` : '—'],
                ['Cobertura', selectedGoal ? `${value(selectedGoal.porcentaje_cobertura)}%` : '—'],
                ['Estado de la meta', selectedGoal ? (Number(selectedGoal.meta_alcanzada) ? 'Alcanzada' : 'No alcanzada') : '—']
            ], ['*', 150]),
            section('Top 5 actividades del mes'),
            ...(config.topActividades?.length ? [table(['Actividad','Cantidad'], config.topActividades.map(row => [String(row.actividad || 'Sin especificar'), String(row.cantidad || 0)]), ['*',80])] : [empty('No hay actividades históricas para el mes seleccionado.')]),
            section('Top 5 clientes del mes'),
            ...(config.topClientes?.length ? [table(['Cliente','Cantidad'], config.topClientes.map(row => [String(row.cliente || 'Sin especificar'), String(row.cantidad || 0)]), ['*',80])] : [empty('No hay clientes históricos para el mes seleccionado.')]),
            section('Horas por cliente'),
            ...(config.horasPorCliente?.length ? [table(['Cliente','Horas'], config.horasPorCliente.map(row => [String(row.cliente || 'Sin especificar'), `${value(row.horas)} h`]), ['*',80])] : [empty('No hay distribución de horas por cliente para el mes seleccionado.')]),
            section('Distribución de actividades del mes'),
            ...(config.actividadesPorTipo?.length ? [table(['Actividad','Cantidad'], config.actividadesPorTipo.map(row => [String(row.actividad || 'Sin especificar'), String(row.cantidad || 0)]), ['*',80])] : [empty('No hay distribución de actividades para el mes seleccionado.')]),
            section('Mis métricas históricas'),
            table(['Métrica', monthYear(metrics.mesAnterior), monthYear(metrics.mesPrevio), 'Variación'], [
                ['Horas', value(currentMetrics.horas), value(previousMetrics.horas), `${Number(variation.horas || 0) >= 0 ? '+' : ''}${value(variation.horas)}%`],
                ['Actividades', value(currentMetrics.actividades), value(previousMetrics.actividades), `${Number(variation.actividades || 0) >= 0 ? '+' : ''}${value(variation.actividades)}%`],
                ['Clientes', value(currentMetrics.clientes), value(previousMetrics.clientes), `${Number(variation.clientes || 0) >= 0 ? '+' : ''}${value(variation.clientes)}%`]
            ], ['*',90,90,70]),
            section('Tendencia de los últimos 6 meses'),
            ...(trends.length ? [table(['Mes','Horas','Actividades','Clientes'], trends.map(row => [monthYear(row.mes), value(row.total_horas), value(row.total_actividades), value(row.total_clientes)]), ['*',70,75,70])] : [empty('No hay datos suficientes para mostrar tendencias históricas.')]),
            section('Historial de metas mensuales'),
            ...(goals.length ? [table(['Mes/Año','Meta','Alcanzadas','Cobertura','Estado'], goals.map(goal => [
                `${monthName(goal.mes)} ${goal.anio}`,
                `${value(goal.meta_mensual)} h`,
                `${value(goal.horas_alcanzadas)} h`,
                `${value(goal.porcentaje_cobertura)}%`,
                Number(goal.meta_alcanzada) ? 'Alcanzada' : 'No alcanzada'
            ]), ['*',65,70,65,75])] : [empty('Todavía no hay historial de metas mensuales.')]),
            section('Historial Top 5'),
            ...(top5.length ? [table(['Posición','Mes/Año','Horas','Fecha de registro'], top5.map(row => [
                `${row.posicion}° lugar`, `${monthName(row.mes)} ${row.anio}`, `${value(row.horas_totales)} h`, String(row.fecha_registro || '—')
            ]), [65,'*',65,110])] : [empty('El usuario todavía no registra posiciones en el Top 5.')])
        ];

        const safeUser = String(config.usuarioNombre || 'Usuario').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^A-Za-z0-9]+/g, '_').replace(/^_|_$/g, '');
        const safeMonth = String(config.mesEtiqueta || selectedMonth).normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^A-Za-z0-9]+/g, '_').replace(/^_|_$/g, '');
        window.pdfMake.createPdf({
            pageSize:'A4', pageMargins:[34,32,34,38], content,
            footer:(page, pages) => ({text:`Historial de ${config.usuarioNombre || 'usuario'} · Página ${page} de ${pages}`, alignment:'center', color:'#8490a6', fontSize:8}),
            defaultStyle:{fontSize:8.5, color:'#5c667a'},
            styles:{brand:{fontSize:9,bold:true,color:'#945295'}, title:{fontSize:18,bold:true,color:'#252951',margin:[0,2,0,14]}, label:{fontSize:7,color:'#8490a6'}, value:{fontSize:10,bold:true,color:'#4a5568'}, sectionTitle:{fontSize:11,bold:true,color:'#003a8c'}, tableHeader:{bold:true,color:'#ffffff',fillColor:'#324693',margin:[3,3]}, metric:{alignment:'center',bold:true,color:'#324693',fillColor:'#f4f6fb',margin:[4,6,4,6]} }
        }).download(`Historial_${safeUser}_${safeMonth}.pdf`);
    });
}());
