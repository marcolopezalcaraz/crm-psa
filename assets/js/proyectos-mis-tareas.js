$(function() {
    $('#pmMisTareasTable').DataTable({
        language: { url: '/assets/lib/datatables/i18n/es-ES.json' },
        order: [[5, 'asc']],
        dom: 'lfrtip',
        buttons: []
    });
});
