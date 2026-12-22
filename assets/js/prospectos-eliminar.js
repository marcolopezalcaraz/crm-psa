(function () {
    'use strict';
    var form = document.getElementById('formEliminarProspecto');
    if (!form) return;
    form.addEventListener('submit', function (event) {
        var confirmation = document.getElementById('confirmacion');
        if (!confirmation || confirmation.value.trim() !== 'ELIMINAR') {
            event.preventDefault();
            window.alert('Debe escribir "ELIMINAR" para confirmar la eliminación.');
            return;
        }
        if (!window.confirm('¿Está seguro de que desea eliminar este prospecto? Esta acción no se puede deshacer.')) {
            event.preventDefault();
        }
    });
})();
