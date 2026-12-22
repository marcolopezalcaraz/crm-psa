$(document).ready(function() {
            $('#notificacionesTable').DataTable({
                "language": {
                    "url": "/assets/lib/datatables/i18n/es-ES.json"
                },
                "order": [[0, "desc"]]
            });
        });
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!window.confirm(form.getAttribute('data-confirm'))) event.preventDefault();
    });
});
