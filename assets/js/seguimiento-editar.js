// Funcionalidad para las secciones colapsables
        $(document).ready(function() {
            // Manejar el giro de los iconos chevron
            $('.card-header').on('click', function() {
                var icon = $(this).find('.fa-chevron-down');
                icon.toggleClass('fa-chevron-down fa-chevron-up');
            });

            // Expandir automáticamente la primera sección al cargar
            $('#collapseBasic').collapse('show');
        });
