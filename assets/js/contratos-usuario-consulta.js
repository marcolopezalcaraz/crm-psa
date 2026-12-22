$(function(){
    const idioma={url:'/assets/lib/datatables/i18n/es-ES.json'};
    const exportDataNode=document.getElementById('contratosUsuarioExportData');
    const exportData=exportDataNode?JSON.parse(exportDataNode.textContent||'{}'):{};
    const userName=(exportData.userName||'Usuario').trim()||'Usuario';
    const safeUserName=userName.normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-zA-Z0-9]+/g,'_').replace(/^_+|_+$/g,'')||'Usuario';
    const generatedAt=new Intl.DateTimeFormat('es-PY',{dateStyle:'short',timeStyle:'short'}).format(new Date());

    function exportCell(data,row,column,node){
        if(!node)return $('<div>').html(data).text().trim();
        return (node.innerText||node.textContent||'').split(/\r?\n/).map(function(part){return part.trim();}).filter(Boolean).join(' - ');
    }

    function exportButtons(tableName,fileName,columns){
        const title=tableName+' - '+userName;
        const message='Usuario: '+userName+' | Generado: '+generatedAt;
        const exportOptions={
            columns:columns,
            modifier:{search:'applied',order:'applied',page:'all'},
            format:{body:exportCell}
        };
        return [
            {
                extend:'excelHtml5',
                text:'<i class="fas fa-file-excel" aria-hidden="true"></i> Excel',
                className:'btn-contract-export btn-contract-export--excel',
                title:title,
                messageTop:message,
                filename:fileName+'_'+safeUserName,
                exportOptions:exportOptions
            },
            {
                extend:'pdfHtml5',
                text:'<i class="fas fa-file-pdf" aria-hidden="true"></i> PDF',
                className:'btn-contract-export btn-contract-export--pdf',
                title:title,
                messageTop:message,
                filename:fileName+'_'+safeUserName,
                orientation:'landscape',
                pageSize:'A4',
                exportOptions:exportOptions,
                customize:function(doc){
                    doc.pageMargins=[24,38,24,34];
                    doc.defaultStyle.fontSize=8;
                    doc.styles.title={fontSize:15,bold:true,color:'#002884',margin:[0,0,0,8]};
                    doc.styles.tableHeader={bold:true,fontSize:8,color:'#ffffff',fillColor:'#002884',alignment:'center'};
                    doc.footer=function(currentPage,pageCount){
                        return {text:'Página '+currentPage+' de '+pageCount,alignment:'right',fontSize:8,color:'#6c7185',margin:[0,10,24,0]};
                    };
                    const table=doc.content.find(function(item){return item.table;});
                    if(table)table.layout='lightHorizontalLines';
                }
            }
        ];
    }

    function options(tableName,fileName,columns,order){
        return {
            dom:'<"contract-table-toolbar"<"contract-table-controls"lB>f>rtip',
            buttons:exportButtons(tableName,fileName,columns),
            order:order,
            pageLength:10,
            lengthMenu:[[10,25,50,-1],[10,25,50,'Todos']],
            language:idioma
        };
    }

    const ejecuciones=$('#tablaEjecucionesHabilitadas');
    if(ejecuciones.length&&ejecuciones.find('tbody tr').length){
        ejecuciones.DataTable(options('Ejecuciones habilitadas','Ejecuciones_habilitadas',[0,1,2,3,4,5,6],[[0,'desc']]));
    }
    const tareas=$('#tablaTareasContractuales');
    if(tareas.length&&tareas.find('tbody tr').length){
        tareas.DataTable(options('Mis tareas contractuales','Mis_tareas_contractuales',[0,1,2,3,4,5],[[0,'asc']]));
    }
    const historial=$('#tablaHistorialContratos');
    if(historial.length&&historial.find('tbody tr').length){
        historial.DataTable({dom:'lfrtip',buttons:[],order:[[0,'desc']],pageLength:10,language:idioma});
    }
});
