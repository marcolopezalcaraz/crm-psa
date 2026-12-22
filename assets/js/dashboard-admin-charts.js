(function () {
    'use strict';

    const node = document.getElementById('dashboard-admin-data');
    if (!node || typeof Chart === 'undefined') return;

    const datos = JSON.parse(node.textContent || '{}');
    const numero = new Intl.NumberFormat('es-PY');
    const paleta = {
        azul: '#002884', azulMedio: '#324693', azulClaro: '#6278a8',
        azulOscuro: '#252951', naranja: '#eb9326', rojo: '#c74640', gris: '#939aa8'
    };

    function normalizar(valor) {
        return String(valor || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function prepararSerie(serie) {
        const etiquetas = Array.isArray(serie && serie.labels) ? serie.labels : [];
        const valores = Array.isArray(serie && serie.values) ? serie.values : [];
        return etiquetas.map((etiqueta, indice) => ({
            label: String(etiqueta || '').trim() || 'Sin especificar',
            value: Number(valores[indice]) || 0
        })).filter(item => item.value > 0);
    }

    function completarCategorias(serie, categorias) {
        const etiquetas = Array.isArray(serie && serie.labels) ? serie.labels : [];
        const valores = Array.isArray(serie && serie.values) ? serie.values : [];
        const cantidades = new Map();
        etiquetas.forEach((etiqueta, indice) => {
            const nombre = String(etiqueta || '').trim() || 'Sin especificar';
            cantidades.set(normalizar(nombre), (cantidades.get(normalizar(nombre)) || 0) + (Number(valores[indice]) || 0));
        });
        const resultado = categorias.map(nombre => ({label: nombre, value: cantidades.get(normalizar(nombre)) || 0}));
        const catalogo = new Set(categorias.map(normalizar));
        cantidades.forEach((value, clave) => {
            if (!catalogo.has(clave)) {
                const indice = etiquetas.findIndex(etiqueta => normalizar(etiqueta || 'Sin especificar') === clave);
                resultado.push({label: indice >= 0 ? (String(etiquetas[indice]).trim() || 'Sin especificar') : 'Sin especificar', value});
            }
        });
        return resultado;
    }

    function mostrarSinDatos(canvas) {
        canvas.hidden = true;
        const mensaje = document.createElement('div');
        mensaje.className = 'dashboard-chart-empty';
        mensaje.innerHTML = '<i class="fas fa-chart-pie" aria-hidden="true"></i><span>Sin datos para mostrar</span>';
        canvas.parentElement.appendChild(mensaje);
    }

    function colorPipeline(etapa) {
        const valor = normalizar(etapa);
        if (valor.includes('ganado')) return paleta.azul;
        if (valor.includes('perdido')) return paleta.rojo;
        if (valor.includes('negoci')) return paleta.naranja;
        if (valor.includes('propuesta')) return paleta.azulMedio;
        if (valor.includes('calific') || valor.includes('contact')) return paleta.azulClaro;
        return paleta.gris;
    }

    function colorEstado(estado) {
        const valor = normalizar(estado);
        if (valor.includes('cancel') || valor.includes('rescind')) return paleta.rojo;
        if (valor.includes('venc') || valor.includes('paus')) return paleta.naranja;
        if (valor.includes('renov')) return paleta.azulClaro;
        if (valor.includes('progreso') || valor.includes('ejec')) return paleta.azulMedio;
        if (valor.includes('activ') || valor.includes('vigente')) return paleta.azul;
        if (valor.includes('final') || valor.includes('complet')) return paleta.azulOscuro;
        return paleta.gris;
    }

    function leyendaConCantidad(chart) {
        const dataset = chart.data.datasets[0] || {};
        const colores = Array.isArray(dataset.backgroundColor) ? dataset.backgroundColor : [];
        return (chart.data.labels || []).map((etiqueta, indice) => ({
            text: `${String(etiqueta || 'Sin especificar')} (${numero.format(Number((dataset.data || [])[indice]) || 0)})`,
            fillStyle: colores[indice] || paleta.gris,
            strokeStyle: dataset.borderColor || '#fff',
            lineWidth: Number(dataset.borderWidth) || 0,
            hidden: !chart.getDataVisibility(indice),
            index: indice
        }));
    }

    function crearBarras(id, serie) {
        const canvas = document.getElementById(id);
        if (!canvas) return;
        const items = prepararSerie(serie);
        if (!items.length) { mostrarSinDatos(canvas); return; }
        const etiquetas = items.map(item => item.label);
        const valores = items.map(item => item.value);
        const colores = etiquetas.map(colorPipeline);
        new Chart(canvas, {
            type: 'bar',
            data: {labels: etiquetas, datasets: [{label: 'Oportunidades', data: valores, backgroundColor: colores, borderColor: colores, borderRadius: 7, borderSkipped: false, maxBarThickness: 64}]},
            options: {
                responsive: true, maintainAspectRatio: false, layout: {padding: {top: 4, right: 8}},
                plugins: {legend: {display: false}, tooltip: {callbacks: {label: contexto => `Oportunidades: ${numero.format(contexto.parsed.y)}`}}},
                scales: {
                    x: {grid: {display: false}, border: {display: false}, ticks: {color: '#667085'}},
                    y: {beginAtZero: true, grace: '10%', border: {display: false}, grid: {color: 'rgba(37,41,81,.08)'}, ticks: {precision: 0, stepSize: 1, color: '#667085'}}
                }
            }
        });
    }

    function crearDona(id, serie, colores, categorias = null) {
        const canvas = document.getElementById(id);
        if (!canvas) return;
        const items = Array.isArray(categorias) ? completarCategorias(serie, categorias) : prepararSerie(serie);
        if (!items.some(item => item.value > 0)) { mostrarSinDatos(canvas); return; }
        const etiquetas = items.map(item => item.label);
        const valores = items.map(item => item.value);
        const coloresVisibles = items.map(item => colores(item.label));
        new Chart(canvas, {
            type: 'doughnut',
            data: {labels: etiquetas, datasets: [{data: valores, backgroundColor: coloresVisibles, borderColor: '#fff', borderWidth: 3, hoverOffset: 6}]},
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '68%',
                plugins: {
                    dashboardCenterTotal: {display: true},
                    legend: {position: 'bottom', labels: {generateLabels: leyendaConCantidad, usePointStyle: true, boxWidth: 8, padding: 16}},
                    tooltip: {callbacks: {label: contexto => {
                        const valor = Number(contexto.raw) || 0;
                        const total = contexto.dataset.data.reduce((suma, actual) => suma + (Number(actual) || 0), 0);
                        const porcentaje = total ? (valor * 100 / total).toFixed(1).replace('.', ',') : '0';
                        return `${contexto.label}: ${numero.format(valor)} (${porcentaje}%)`;
                    }}}
                }
            }
        });
    }

    Chart.register({
        id: 'dashboardCenterTotal',
        afterDraw(chart, args, opciones) {
            if (!opciones.display || chart.config.type !== 'doughnut') return;
            const meta = chart.getDatasetMeta(0);
            if (!meta.data.length) return;
            const total = chart.data.datasets[0].data.reduce((suma, actual) => suma + (Number(actual) || 0), 0);
            const centro = meta.data[0];
            const ctx = chart.ctx;
            ctx.save();
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = '#252951';
            ctx.font = '700 22px Nunito, sans-serif';
            ctx.fillText(numero.format(total), centro.x, centro.y - 5);
            ctx.fillStyle = '#858796';
            ctx.font = '600 10px Nunito, sans-serif';
            ctx.fillText('TOTAL', centro.x, centro.y + 15);
            ctx.restore();
        }
    });

    crearBarras('pipelineChart', datos.pipeline);
    crearDona('contratosEstadoChart', datos.estados, colorEstado, ['Borrador', 'Vigente', 'Finalizado', 'Vencido', 'Cancelado']);
    crearDona('contratosMonedaChart', datos.monedas, moneda => normalizar(moneda).includes('guarani') ? paleta.azul : (normalizar(moneda).includes('dolar') ? paleta.azulClaro : paleta.gris), ['Guaraníes', 'Dólares']);
}());
