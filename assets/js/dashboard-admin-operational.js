(function () {
    'use strict';

    const dataNode = document.getElementById('dashboard-operational-data');
    const modal = document.getElementById('dashboardOperationalModal');
    if (!dataNode || !modal || typeof window.jQuery === 'undefined') return;

    let groups = {};
    try {
        groups = JSON.parse(dataNode.textContent || '{}');
    } catch (error) {
        groups = {};
    }

    const title = document.getElementById('dashboardOperationalTitle');
    const summary = document.getElementById('dashboardOperationalSummary');
    const list = document.getElementById('dashboardOperationalList');
    const empty = document.getElementById('dashboardOperationalEmpty');

    function appendText(parent, tag, className, value) {
        const node = document.createElement(tag);
        node.className = className;
        node.textContent = value || '';
        parent.appendChild(node);
    }

    window.jQuery(modal).on('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const key = trigger ? trigger.getAttribute('data-dashboard-detail') : '';
        const group = groups[key] || { titulo: 'Detalle operativo', total: 0, items: [] };
        const items = Array.isArray(group.items) ? group.items : [];

        title.textContent = group.titulo || 'Detalle operativo';
        summary.textContent = items.length < Number(group.total || 0)
            ? 'Mostrando '+items.length+' de '+Number(group.total || 0)+' registros.'
            : Number(group.total || 0)+' registro(s).';
        list.textContent = '';
        empty.classList.toggle('d-none', items.length !== 0);

        items.forEach(function (item) {
            const row = document.createElement('div');
            row.className = 'list-group-item px-0 dashboard-operational-item d-flex align-items-center justify-content-between';
            const content = document.createElement('div');
            content.className = 'pr-3';
            appendText(content, 'div', 'font-weight-bold text-gray-800', item.titulo);
            appendText(content, 'div', 'small text-muted', item.subtitulo);
            appendText(content, 'div', 'small text-russell-blue mt-1', item.meta);
            row.appendChild(content);
            if (typeof item.url === 'string' && item.url.indexOf('/') === 0) {
                const link = document.createElement('a');
                link.className = 'btn btn-sm btn-outline-primary flex-shrink-0';
                link.href = item.url;
                const actionLabel = typeof item.accion === 'string' && item.accion ? item.accion : 'Ver detalle';
                link.innerHTML = '<i class="fas fa-eye mr-1" aria-hidden="true"></i> '+actionLabel;
                link.setAttribute('aria-label', actionLabel+' '+String(item.titulo || ''));
                row.appendChild(link);
            }
            list.appendChild(row);
        });
    });
}());
