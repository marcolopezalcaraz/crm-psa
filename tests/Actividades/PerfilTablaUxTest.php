<?php
$root=dirname(__DIR__,2);
$errores=[];
$vista=file_get_contents($root.'/views/actividades/profile.php');
$js=file_get_contents($root.'/assets/js/actividades-profile-graficos.js');
$css=file_get_contents($root.'/assets/css/actividades-profile.css');
$repo=file_get_contents($root.'/app/Actividades/RegistroEstadisticaRepository.php');

foreach(['profile-filter-form','profile-filter-actions','profile-filter-help','profile-table-actions-heading'] as $marca)if(!str_contains($vista,$marca))$errores[]='Falta estructura UX del perfil: '.$marca;
foreach(["extend:'excelHtml5'","extend:'pdfHtml5'",'profile-report-button--email',"$('#modalEnviarActividadesEmail').modal('show')"] as $marca)if(!str_contains($js,$marca))$errores[]='Falta acción agrupada de la tabla: '.$marca;
if(str_contains($js,"extend:'print'"))$errores[]='La tabla todavía ofrece Print en lugar de PDF';
foreach(['.profile-filter-button','.profile-filter-help','.profile-table-toolbar','.profile-report-button--excel','.profile-report-button--pdf','.profile-report-button--email'] as $marca)if(!str_contains($css,$marca))$errores[]='Falta estilo UX del perfil: '.$marca;
if(!str_contains($vista,'actividades-profile-graficos.js?v='))$errores[]='El perfil no invalida la caché de sus gráficos y tabla';
foreach(['<th>Tipo</th>','<th>Actividad / Tarea</th>','<th>Contrato</th>','activity-type-badge--contract','activity-contract-code'] as $marca)if(!str_contains($vista,$marca))$errores[]='La tabla no distingue tareas contractuales: '.$marca;
foreach(['r.contrato_asignacion_id','co.numero_contrato','LEFT JOIN contratos co','COALESCE(ca.titulo,a.descripcion)'] as $marca)if(!str_contains($repo,$marca))$errores[]='La consulta del perfil no identifica la tarea contractual: '.$marca;
if(!str_contains($js,'targets:[14]')||!str_contains($js,'columns:[0,1,2,3,4,5,6,7,8,9,10,11,12]'))$errores[]='DataTables no contempla las nuevas columnas contractuales';

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "PerfilTablaUx: OK\n";
