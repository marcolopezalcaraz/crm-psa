// Establecer fecha de seguimiento como hoy por defecto
        document.getElementById('fecha_seguimiento').valueAsDate = new Date();
        
        // Establecer próximo seguimiento como 7 días después por defecto
        var proximo = new Date();
        proximo.setDate(proximo.getDate() + 7);
        document.getElementById('fecha_proximo_seguimiento').valueAsDate = proximo;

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
