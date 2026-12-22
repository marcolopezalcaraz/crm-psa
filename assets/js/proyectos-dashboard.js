$(document).ready(function() {
    $('#pmProyectosTable').DataTable({
        language: { url: '/assets/lib/datatables/i18n/es-ES.json' },
        order: [[5, 'desc']],
        pageLength: 25,
        dom: 'lfrtip',
        buttons: []
    });
});
