(function ($) {
    'use strict';

    const node = document.getElementById('clientesReporteDatos');
    const datos = node ? JSON.parse(node.textContent || '{}') : {};

    $(function () {
        $('#resumenTable').DataTable({
            pageLength: 10,
            order: [[3, 'desc'], [4, 'desc']],
            dom: 'Bfrtip',
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'].map(function (extend) {
                return {extend: extend, title: 'Reporte de Clientes - Russell Bedford Paraguay', exportOptions: {columns: [0,1,2,3,4,5,6]}};
            }),
            language: {url: '/assets/lib/datatables/i18n/es-ES.json'}
        });

        const top = document.getElementById('topClientesChart');
        if (top) new Chart(top.getContext('2d'), {
            type: 'bar',
            data: {labels: datos.topLabels || [], datasets: [{label:'Horas',data:datos.topHoras || [],backgroundColor:'rgba(0,40,132,.8)',borderColor:'rgba(0,40,132,1)',borderWidth:1}]},
            options: {responsive:true,scales:{y:{beginAtZero:true,title:{display:true,text:'Horas'}}},plugins:{legend:{display:false}}}
        });

        const departamentos = document.getElementById('departamentosChart');
        if (departamentos) new Chart(departamentos.getContext('2d'), {
            type: 'doughnut',
            data: {labels:datos.departamentoLabels || [],datasets:[{data:datos.departamentoHoras || [],backgroundColor:['rgba(0,40,132,.8)','rgba(0,175,211,.8)','rgba(0,174,171,.8)','rgba(235,147,38,.8)','rgba(154,53,151,.8)','rgba(37,41,81,.8)','rgba(0,40,132,.6)','rgba(0,175,211,.6)'],borderWidth:2}]},
            options: {responsive:true,plugins:{legend:{position:'bottom'}}}
        });

        $('.ver-detalle-cliente').on('click', function () {
            const boton=$(this), contenido=$('#detalleClienteContent');
            $('#detalleClienteModalLabel').text('Detalle de: '+boton.data('cliente-nombre'));
            contenido.html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Cargando...</div>');
            $('#detalleClienteModal').modal('show');
            $.get(datos.detalleUrl || '/clientes/reporte/detalle',{cliente_id:boton.data('cliente-id'),fecha_desde:datos.fechaDesde,fecha_hasta:datos.fechaHasta})
                .done(function(html){contenido.html(html);})
                .fail(function(){contenido.html('<div class="alert alert-danger">Error al cargar el detalle del cliente.</div>');});
        });
    });
})(jQuery);
