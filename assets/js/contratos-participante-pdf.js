(function () {
    'use strict';

    const button = document.getElementById('exportarActividadParticipantePdf');
    const dataNode = document.getElementById('actividadParticipantePdfData');
    if (!button || !dataNode) return;

    const data = JSON.parse(dataNode.textContent || '{}');
    const navy = '#20284f';
    const blue = '#003a8c';
    const cyan = '#00a7c4';
    const purple = '#7b3294';
    const orange = '#ef9421';
    const light = '#eef1f7';
    const border = '#d9dfeb';
    const muted = '#69758a';

    const text = function (value, fallback) {
        return value === null || value === undefined || value === '' ? (fallback || '-') : String(value);
    };
    const date = function (value) {
        if (!value) return '-';
        const parts = String(value).slice(0, 10).split('-');
        return parts.length === 3 ? parts[2] + '/' + parts[1] + '/' + parts[0] : String(value);
    };
    const time = function (value) { return value ? String(value).slice(0, 5) : '-'; };
    const decimal = function (value) { return Number(value || 0).toLocaleString('es-PY', {minimumFractionDigits: 1, maximumFractionDigits: 1}); };
    const hours = function (value) {
        const totalMinutes = Math.max(0, Math.round(Number(value || 0) * 60));
        return Math.floor(totalMinutes / 60) + 'h ' + (totalMinutes % 60) + 'm';
    };
    const state = function (value) {
        const labels = {pendiente: 'Pendiente', en_progreso: 'En progreso', completada: 'Completada', cancelada: 'Cancelada', planificada: 'Planificada', pausada: 'Pausada'};
        return labels[value] || text(value);
    };
    const safeName = function (value) {
        return text(value, 'participante').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^A-Za-z0-9_-]+/g, '-').replace(/^-+|-+$/g, '');
    };
    const tableLayout = {
        hLineColor: function () { return border; },
        vLineColor: function () { return border; },
        paddingLeft: function () { return 5; },
        paddingRight: function () { return 5; },
        paddingTop: function () { return 4; },
        paddingBottom: function () { return 4; }
    };
    const headerCell = function (label) { return {text: label, style: 'tableHeader'}; };
    const emptyRow = function (message, columns) { return [{text: message, colSpan: columns, alignment: 'center', color: muted, margin: [0, 8]}].concat(Array(columns - 1).fill('')); };
    const metric = function (label, value, color) {
        return {margin: [7, 7], stack: [{text: label, style: 'metricLabel'}, {text: value, bold: true, fontSize: 13, color: color || navy, margin: [0, 3, 0, 0]}]};
    };

    button.addEventListener('click', function () {
        if (!window.pdfMake) {
            window.alert('No se pudo cargar el generador de PDF. Recargue la página e intente nuevamente.');
            return;
        }

        const executions = Array.isArray(data.ejecuciones) ? data.ejecuciones : [];
        const tasks = Array.isArray(data.tareas) ? data.tareas : [];
        const records = Array.isArray(data.registros) ? data.registros : [];
        const totals = data.totales || {};
        const contract = data.contrato || {};
        const participant = data.participante || {};

        const executionBody = [[headerCell('Ejecución'), headerCell('Período'), headerCell('Estado')]].concat(
            executions.length ? executions.map(function (row) {
                return [text(row.titulo), date(row.periodo_desde) + ' - ' + date(row.periodo_hasta), state(row.estado)];
            }) : [emptyRow('Sin ejecuciones asociadas.', 3)]
        );

        const taskBody = [[headerCell('Tarea contractual'), headerCell('Ejecución'), headerCell('Período'), headerCell('Estimadas'), headerCell('Reales'), headerCell('Estado'), headerCell('Registros')]].concat(
            tasks.length ? tasks.map(function (row) {
                return [
                    {stack: [{text: text(row.titulo), bold: true, color: navy}, {text: text(row.tarea_catalogo_nombre, ''), fontSize: 7, color: muted}]},
                    text(row.ejecucion_titulo),
                    date(row.fecha_inicio) + ' - ' + date(row.fecha_limite),
                    row.horas_estimadas === null || row.horas_estimadas === '' ? 'Sin estimación' : decimal(row.horas_estimadas) + ' h',
                    decimal(row.horas_reales) + ' h',
                    state(row.estado),
                    String(Number(row.registros_total || 0))
                ];
            }) : [emptyRow('No tiene tareas contractuales asignadas.', 7)]
        );

        const recordBody = [[headerCell('Fecha'), headerCell('Ejecución / asignación'), headerCell('Actividad'), headerCell('Horario'), headerCell('Normales'), headerCell('Extras'), headerCell('Total'), headerCell('Comentario')]].concat(
            records.length ? records.map(function (row) {
                const excluded = Boolean(row.excluida_contrato);
                return [
                    {text: date(row.fecha_actividad) + (excluded ? '\nExcl. contrato' : ''), color: excluded ? muted : navy},
                    {stack: [{text: text(row.ejecucion_titulo), bold: true}, {text: text(row.asignacion_titulo), fontSize: 7, color: muted}]},
                    text(row.actividad_nombre),
                    time(row.hora_inicio) + ' - ' + time(row.hora_fin),
                    hours(row.horas_normales),
                    hours(row.horas_extras),
                    {text: hours(row.horas_total), bold: true, color: blue},
                    text(row.comentario_adicional)
                ];
            }) : [emptyRow('Este participante todavía no registró horas en el contrato.', 8)]
        );

        const content = [
            {table: {widths: [56, '*', 150], body: [[
                data.logo ? {image: data.logo, width: 38, alignment: 'center', margin: [0, 2]} : '',
                {margin: [2, 3], stack: [
                    {text: 'INFORME DE ACTIVIDAD CONTRACTUAL', color: '#55d6e8', bold: true, fontSize: 9},
                    {text: text(participant.name), color: '#ffffff', bold: true, fontSize: 20, margin: [0, 3, 0, 2]},
                    {text: text(participant.cargo_profesional, 'Sin cargo profesional asignado'), color: '#dce3f0', fontSize: 9}
                ]},
                {alignment: 'right', margin: [0, 5], stack: [
                    {text: text(contract.numero_contrato), color: '#ffffff', bold: true, fontSize: 10},
                    {text: text(contract.cliente_nombre), color: '#dce3f0', fontSize: 8, margin: [0, 3, 0, 0]},
                    {text: 'Generado: ' + text(data.generado), color: '#9eabc0', fontSize: 7, margin: [0, 8, 0, 0]}
                ]}
            ]]}, layout: 'noBorders', fillColor: navy, margin: [0, 0, 0, 4]},
            {canvas: [{type: 'rect', x: 0, y: 0, w: 236, h: 4, color: cyan}, {type: 'rect', x: 236, y: 0, w: 236, h: 4, color: purple}, {type: 'rect', x: 472, y: 0, w: 236, h: 4, color: orange}], margin: [0, 0, 0, 14]},
            {table: {widths: ['*', '*', '*', '*'], body: [[
                metric('Ejecuciones', String(executions.length), blue),
                metric('Tareas contractuales', String(tasks.length), purple),
                metric('Registros de horas', String(records.length), cyan),
                metric('Horas registradas', hours(totals.total), orange)
            ]]}, layout: tableLayout, margin: [0, 0, 0, 15]},
            {text: 'Ejecuciones en las que participa', style: 'sectionTitle'},
            {table: {headerRows: 1, widths: ['*', 150, 95], body: executionBody, dontBreakRows: true}, layout: tableLayout, margin: [0, 0, 0, 15]},
            {text: 'Tareas contractuales asignadas', style: 'sectionTitle'},
            {table: {headerRows: 1, widths: [145, 125, 100, 65, 55, 60, 45], body: taskBody, dontBreakRows: true}, layout: tableLayout, margin: [0, 0, 0, 15]},
            {text: 'Registros de horas', style: 'sectionTitle', pageBreak: tasks.length > 8 ? 'before' : undefined},
            {table: {headerRows: 1, widths: [55, 125, 120, 65, 48, 45, 48, '*'], body: recordBody, dontBreakRows: true}, layout: tableLayout},
            {table: {widths: ['*', 95, 95, 95, 115], body: [[
                {text: 'TOTALES', bold: true, color: navy, alignment: 'right'},
                {text: 'Normales\n' + hours(totals.normales), alignment: 'right'},
                {text: 'Extras\n' + hours(totals.extras), alignment: 'right'},
                {text: 'Total\n' + hours(totals.total), alignment: 'right', bold: true, color: blue},
                {text: 'Computables al contrato\n' + hours(totals.en_contrato), alignment: 'right', bold: true, color: cyan}
            ]]}, layout: tableLayout, margin: [0, 7, 0, 0]}
        ];

        const doc = {
            pageSize: 'A4',
            pageOrientation: 'landscape',
            pageMargins: [28, 28, 28, 34],
            content: content,
            defaultStyle: {fontSize: 8, color: '#4f5b70'},
            styles: {
                sectionTitle: {fontSize: 11, bold: true, color: blue, margin: [0, 0, 0, 6]},
                tableHeader: {bold: true, color: navy, fillColor: light, fontSize: 7, margin: [0, 2]},
                metricLabel: {fontSize: 7, color: muted, bold: true}
            },
            footer: function (currentPage, pageCount) {
                return {columns: [
                    {text: 'Russell Bedford Paraguay - Informe interno', color: '#8490a6', fontSize: 7, margin: [28, 0, 0, 0]},
                    {text: 'Página ' + currentPage + ' de ' + pageCount, alignment: 'right', color: '#8490a6', fontSize: 7, margin: [0, 0, 28, 0]}
                ]};
            }
        };
        const fileName = 'actividad-' + safeName(participant.name) + '-' + safeName(contract.numero_contrato) + '.pdf';
        window.pdfMake.createPdf(doc).download(fileName);
    });
})();
