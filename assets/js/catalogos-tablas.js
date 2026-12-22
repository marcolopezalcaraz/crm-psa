(function ($) {
    'use strict';

    $(function () {
        $('#clientesCatalogoTable').DataTable({ dom: 'lfrtip', buttons: [], pageLength: 10, order: [[1, 'asc']] });
        $('.catalogo-table').DataTable({ dom: 'lfrtip', buttons: [], pageLength: 10, order: [[0, 'asc']] });

        $(document).on('submit', 'form[data-confirm]', function (event) {
            if (!window.confirm(this.dataset.confirm || '¿Desea continuar?')) {
                event.preventDefault();
            }
        });
    });
})(jQuery);
