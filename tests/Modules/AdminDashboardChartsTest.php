<?php
declare(strict_types=1);

$root=dirname(__DIR__,2);
$errores=[];
$vista=(string)file_get_contents($root.'/views/dashboards/admin.php');
$js=(string)file_get_contents($root.'/assets/js/dashboard-admin-charts.js');

foreach(["type: 'doughnut'","cutout: '68%'",'ticks: {precision: 0, stepSize: 1','leyendaConCantidad','hoverOffset: 6'] as $marca)if(!str_contains($js,$marca))$errores[]='Falta configuración Chart.js 4 del dashboard: '.$marca;
foreach(['colorPipeline','colorEstado','paleta.azul','paleta.azulMedio','paleta.naranja','paleta.rojo'] as $marca)if(!str_contains($js,$marca))$errores[]='Falta paleta corporativa y semántica del dashboard: '.$marca;
foreach(['prepararSerie','Sin especificar','mostrarSinDatos','dashboardCenterTotal'] as $marca)if(!str_contains($js,$marca))$errores[]='Falta control de datos incompletos del dashboard: '.$marca;
foreach(['dashboardCurrentDate','dashboardCurrentTime','setInterval(actualizarReloj, 1000)'] as $marca)if(str_contains($js,$marca))$errores[]='El dashboard conserva el reloj retirado: '.$marca;
foreach(['chart.data.labels','dataset.data','dataset.backgroundColor','chart.getDataVisibility'] as $marca)if(!str_contains($js,$marca))$errores[]='La leyenda de dona no obtiene las categorías por segmento: '.$marca;
if(str_contains($js,'Chart.defaults.plugins.legend.labels.generateLabels'))$errores[]='La dona usa el generador global que produce undefined en Chart.js 4';
foreach(['completarCategorias',"['Borrador', 'Vigente', 'Finalizado', 'Vencido', 'Cancelado']","['Guaraníes', 'Dólares']"] as $marca)if(!str_contains($js,$marca))$errores[]='Falta completar categorías sin registros: '.$marca;
if(str_contains($js,"const colors=['#4e73df'"))$errores[]='El dashboard conserva la paleta genérica anterior';
if(!str_contains($vista,'dashboard-admin-charts.js?v='))$errores[]='El dashboard no invalida la caché de los gráficos';
if(str_contains($vista,'getEstadoColor($estado'))$errores[]='La leyenda HTML puede desincronizarse del gráfico de estados';
if(str_contains($vista,"\$moneda['moneda'] == 'PYG' ? 'success' : 'info'"))$errores[]='La leyenda HTML puede desincronizarse del gráfico de monedas';

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "AdminDashboardCharts: OK\n";
