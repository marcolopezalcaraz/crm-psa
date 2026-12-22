(function () {
    'use strict';
    const colors = ['#00aed2', '#324693', '#945295', '#eb9326', '#939598', '#00b9b1'];
    const colorArray = length => Array.from({ length }, (_, index) => colors[index % colors.length]);
    const configs = selector => Array.from(document.querySelectorAll(selector)).map(node => {
        try { return JSON.parse(node.textContent || '{}'); }
        catch (error) { return {}; }
    });

    configs('.actividades-dias-config').forEach(config => {
        const canvas = document.getElementById(`diasNulosChart_${config.userId}`);
        if (!canvas || typeof Chart === 'undefined') return;
        const values = (config.totalDias || []).map(day => (config.diasSinRegistros || []).includes(day) ? 1 : 0);
        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: { labels: config.totalDias || [], datasets: [{ label: 'Día sin registros', data: values, backgroundColor: values.map(value => value ? '#eb9326' : '#00b9b1'), borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 1, ticks: { stepSize: 1, callback: value => value ? 'Sin registro' : '' } } } }
        });
    });

    function barChart(id, rows, labelKey, valueKey, label) {
        const canvas = document.getElementById(id);
        if (!canvas || !rows || !rows.length || typeof Chart === 'undefined') return;
        new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: { labels: rows.map(row => row[labelKey]), datasets: [{ label, data: rows.map(row => row[valueKey]), backgroundColor: colorArray(rows.length), borderColor: colorArray(rows.length), borderWidth: 1 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    configs('.actividades-metricas-config').forEach(config => {
        const suffix = config.userId;
        barChart(`topActividadesChart_${suffix}`, config.topActividades, 'actividad', 'cantidad', 'Cantidad');
        barChart(`topClientesChart_${suffix}`, config.topClientes, 'cliente', 'cantidad', 'Cantidad');
        barChart(`horasClienteChart_${suffix}`, config.horasPorCliente, 'cliente', 'horas', 'Horas');
        const canvas = document.getElementById(`actividadesTipoChart_${suffix}`);
        const rows = config.actividadesPorTipo || [];
        if (canvas && rows.length && typeof Chart !== 'undefined') {
            new Chart(canvas.getContext('2d'), {
                type: 'doughnut',
                data: { labels: rows.map(row => row.actividad), datasets: [{ data: rows.map(row => row.cantidad), backgroundColor: colorArray(rows.length), borderWidth: 2, borderColor: '#fff' }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
            });
        }
    });
}());
