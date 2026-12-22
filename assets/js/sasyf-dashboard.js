(function () {
    'use strict';

    const source = document.getElementById('sasyfDashboardData');
    if (!source || typeof Chart === 'undefined') return;

    let data;
    try {
        data = JSON.parse(source.textContent || '{}');
    } catch (error) {
        return;
    }

    const currencySelect = document.getElementById('sasyfCurrency');
    const charts = {};
    const colors = {
        blue: '#002884',
        cyan: '#00afd3',
        purple: '#9a3597',
        orange: '#eb9326',
        green: '#00aeab',
        red: '#d83b4a',
        gray: '#939598'
    };
    const money = new Intl.NumberFormat('es-PY', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    const monthLabel = new Intl.DateTimeFormat('es-PY', { month: 'short', year: 'numeric', timeZone: 'UTC' });

    function selectedCurrency() {
        return currencySelect ? currencySelect.value : ((data.currencies || [])[0] || '');
    }

    function labelForMonth(month) {
        if (!month) return 'Sin fecha';
        return monthLabel.format(new Date(month + '-01T00:00:00Z')).replace('.', '');
    }

    function aggregate(rows, valueKeys) {
        const grouped = {};
        rows.forEach(row => {
            const key = row.month || 'Sin fecha';
            if (!grouped[key]) grouped[key] = Object.fromEntries(valueKeys.map(value => [value, 0]));
            valueKeys.forEach(value => { grouped[key][value] += Number(row[value] || 0); });
        });
        const keys = Object.keys(grouped).sort((a, b) => a === 'Sin fecha' ? 1 : b === 'Sin fecha' ? -1 : a.localeCompare(b));
        return { keys, grouped };
    }

    function emptyState(canvasId, visible) {
        const node = document.querySelector('[data-empty-for="' + canvasId + '"]');
        if (node) node.classList.toggle('is-visible', visible);
        const canvas = document.getElementById(canvasId);
        if (canvas) canvas.classList.toggle('d-none', visible);
    }

    function replaceChart(id, config) {
        if (charts[id]) charts[id].destroy();
        const canvas = document.getElementById(id);
        if (!canvas) return;
        charts[id] = new Chart(canvas, config);
    }

    function baseOptions(onClick) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            onClick,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 16 } },
                tooltip: {
                    backgroundColor: '#252951',
                    padding: 11,
                    callbacks: { label: context => context.dataset.label + ': ' + money.format(context.parsed.y) + ' ' + selectedCurrency() }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { callback: value => money.format(value) } }
            }
        };
    }

    function filterTable(type, criteria, message) {
        const table = document.querySelector('[data-financial-table="' + type + '"]');
        if (!table) return;
        let visible = 0;
        table.querySelectorAll('tbody tr:not([data-empty-row]):not([data-no-filter-results])').forEach(row => {
            const matches = Object.entries(criteria).every(([key, value]) => !value || row.dataset[key] === value);
            row.classList.toggle('d-none', !matches);
            if (matches) visible++;
        });
        const noResults = table.querySelector('[data-no-filter-results]');
        if (noResults) noResults.classList.toggle('d-none', visible !== 0);
        const messageNode = document.querySelector('[data-filter-message]');
        if (messageNode) {
            messageNode.textContent = message;
            messageNode.classList.remove('d-none');
        }
        const reset = document.querySelector('[data-filter-reset]');
        if (reset) reset.classList.remove('d-none');
        const tabId = type === 'sales' ? '#sasyfClientSales' : '#sasyfClientInstallments';
        const tab = document.querySelector('.nav-link[href="' + tabId + '"]');
        if (tab && window.jQuery) window.jQuery(tab).tab('show');
        document.querySelector('.sasyf-financial-detail')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function resetFilters() {
        document.querySelectorAll('[data-financial-table] tbody tr:not([data-empty-row]):not([data-no-filter-results])').forEach(row => row.classList.remove('d-none'));
        document.querySelectorAll('[data-no-filter-results]').forEach(row => row.classList.add('d-none'));
        document.querySelector('[data-filter-message]')?.classList.add('d-none');
        document.querySelector('[data-filter-reset]')?.classList.add('d-none');
    }

    function renderSchedule(currency) {
        const rows = (data.installments || []).filter(row => row.currency === currency);
        emptyState('sasyfScheduleChart', rows.length === 0);
        if (!rows.length) return charts.sasyfScheduleChart?.destroy();
        const result = aggregate(rows, ['amount', 'balance']);
        const options = baseOptions((event, elements) => {
            if (!elements.length) return;
            const month = result.keys[elements[0].index];
            filterTable('installments', { currency, month }, 'Cuotas de ' + labelForMonth(month) + ' en ' + currency + '.');
        });
        options.plugins.tooltip.callbacks.title = contexts => labelForMonth(result.keys[contexts[0].dataIndex]);
        replaceChart('sasyfScheduleChart', {
            type: 'bar',
            data: {
                labels: result.keys.map(labelForMonth),
                datasets: [
                    { label: 'Monto previsto', data: result.keys.map(key => result.grouped[key].amount), backgroundColor: 'rgba(0, 175, 211, .7)', borderColor: colors.cyan, borderWidth: 1, borderRadius: 4 },
                    { label: 'Saldo pendiente', data: result.keys.map(key => result.grouped[key].balance), backgroundColor: 'rgba(235, 147, 38, .72)', borderColor: colors.orange, borderWidth: 1, borderRadius: 4 }
                ]
            },
            options
        });
    }

    function renderStatuses(currency) {
        const rows = (data.installments || []).filter(row => row.currency === currency);
        emptyState('sasyfInstallmentStatusChart', rows.length === 0);
        if (!rows.length) return charts.sasyfInstallmentStatusChart?.destroy();
        const statuses = ['Sin saldo', 'Vencimiento superado', 'Próximos 30 días', 'Pendientes posteriores'];
        const values = statuses.map(status => rows.filter(row => row.status === status).length);
        replaceChart('sasyfInstallmentStatusChart', {
            type: 'doughnut',
            data: { labels: statuses, datasets: [{ data: values, backgroundColor: [colors.green, colors.red, colors.orange, colors.blue], borderColor: '#fff', borderWidth: 3, hoverOffset: 5 }] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                onClick: (event, elements) => {
                    if (!elements.length) return;
                    const status = statuses[elements[0].index];
                    filterTable('installments', { currency, status }, status + ' · ' + currency + '.');
                },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 13, font: { size: 10 } } },
                    tooltip: { backgroundColor: '#252951', padding: 11, callbacks: { label: context => context.label + ': ' + context.parsed + ' cuota(s)' } }
                }
            }
        });
    }

    function renderBilling(currency) {
        const rows = (data.sales || []).filter(row => row.currency === currency);
        emptyState('sasyfBillingChart', rows.length === 0);
        if (!rows.length) return charts.sasyfBillingChart?.destroy();
        const result = aggregate(rows, ['total', 'balance']);
        const options = baseOptions((event, elements) => {
            if (!elements.length) return;
            const month = result.keys[elements[0].index];
            filterTable('sales', { currency, month }, 'Ventas de ' + labelForMonth(month) + ' en ' + currency + '.');
        });
        options.plugins.tooltip.callbacks.title = contexts => labelForMonth(result.keys[contexts[0].dataIndex]);
        replaceChart('sasyfBillingChart', {
            type: 'line',
            data: {
                labels: result.keys.map(labelForMonth),
                datasets: [
                    { label: 'Total registrado', data: result.keys.map(key => result.grouped[key].total), borderColor: colors.blue, backgroundColor: 'rgba(0, 40, 132, .1)', fill: true, tension: .32, pointRadius: 4, pointBackgroundColor: colors.blue },
                    { label: 'Saldo', data: result.keys.map(key => result.grouped[key].balance), borderColor: colors.purple, backgroundColor: 'rgba(154, 53, 151, .08)', fill: true, tension: .32, pointRadius: 4, pointBackgroundColor: colors.purple }
                ]
            },
            options
        });
    }

    function renderAll() {
        const currency = selectedCurrency();
        resetFilters();
        renderSchedule(currency);
        renderStatuses(currency);
        renderBilling(currency);
    }

    currencySelect?.addEventListener('change', renderAll);
    document.querySelector('[data-filter-reset]')?.addEventListener('click', resetFilters);
    renderAll();
})();
