$(document).ready(function() {
            // Mostrar/ocultar campos según la frecuencia seleccionada
            $('#frecuencia_email').change(function() {
                var frecuencia = $(this).val();
                
                if (frecuencia === 'diario') {
                    $('#hora_diario_group').removeClass('d-none');
                    $('#dia_semanal_group').addClass('d-none');
                } else if (frecuencia === 'semanal') {
                    $('#hora_diario_group').addClass('d-none');
                    $('#dia_semanal_group').removeClass('d-none');
                } else {
                    $('#hora_diario_group').addClass('d-none');
                    $('#dia_semanal_group').addClass('d-none');
                }
            });
        });
