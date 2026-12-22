(function(){
    'use strict';
    const fuente=document.getElementById('actividadProfileDatos');
    if(!fuente)return;
    const datos=JSON.parse(fuente.textContent||'{}');
    $(function(){
        const tabla=$('#actividadesTable');
        if(tabla.length)tabla.DataTable({pageLength:10,lengthMenu:[[10,25,50,-1],[10,25,50,'Todos']],order:[[0,'desc']],columnDefs:[{targets:[14],orderable:false,searchable:false}],responsive:true,dom:'<"profile-table-toolbar"B>rtip',buttons:[{extend:'excelHtml5',text:'<i class="fas fa-file-excel"></i> Excel',className:'btn btn-sm profile-report-button profile-report-button--excel',title:'Mis Actividades - '+datos.userName,footer:true,exportOptions:{columns:[0,1,2,3,4,5,6,7,8,9,10,11,12]}},{extend:'pdfHtml5',text:'<i class="fas fa-file-pdf"></i> PDF',className:'btn btn-sm profile-report-button profile-report-button--pdf',title:'Mis Actividades - '+datos.userName,orientation:'landscape',pageSize:'A4',footer:true,exportOptions:{columns:[0,1,2,3,4,5,6,7,8,9,10,11,12]}},{text:'<i class="fas fa-envelope"></i> Enviar por correo',className:'btn btn-sm profile-report-button profile-report-button--email',action:function(){$('#modalEnviarActividadesEmail').modal('show');}}],language:{url:'/assets/lib/datatables/i18n/es-ES.json'}});
    });
    if(typeof Chart==='undefined')return;
    const area=document.getElementById('myAreaChart');
    if(area)new Chart(area,{type:'line',data:{labels:datos.semanas||[],datasets:[{label:'Horas trabajadas',data:datos.horasPorSemana||[],tension:.3,fill:true,backgroundColor:'rgba(0,175,211,.08)',borderColor:'#00afd3',borderWidth:3,pointBackgroundColor:'#252951',pointBorderColor:'#fff',pointBorderWidth:2,pointRadius:4,pointHoverRadius:6}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{callbacks:{label:context=>`${context.parsed.y} h`}}},scales:{y:{beginAtZero:true,ticks:{callback:value=>value+' h'}}}}});
    const barras=document.getElementById('myBarChart'),colores=['#00aed2','#324693','#945295','#eb9326','#939598','#00b9b1'];
    if(barras)new Chart(barras,{type:'bar',data:{labels:datos.labelsMonths||[],datasets:[{label:'Horas',data:datos.valuesActivities||[],backgroundColor:colores,borderColor:colores,borderWidth:1,borderRadius:5,maxBarThickness:54}]},options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{callbacks:{label:context=>`${context.parsed.y} horas`}}},scales:{y:{beginAtZero:true,ticks:{callback:value=>value+' h'}},x:{grid:{display:false}}}}});
})();
