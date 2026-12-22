$(document).ready(function() {
            const rol = document.getElementById('rol');
            const cargo = document.getElementById('cargo_profesional_id');
            function actualizarCargoObligatorio() {
                if (!cargo) return;
                cargo.required = !!rol && rol.value === 'usuario';
            }
            if (rol) rol.addEventListener('change', actualizarCargoObligatorio);
            actualizarCargoObligatorio();

            $('#usuariosTable').DataTable({
                dom: 'lfrtip',
                buttons: [],
                language: {
                    url: '/assets/lib/datatables/i18n/es-ES.json'
                },
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                order: [[0, 'asc']]
            });
        });
