<?php
$root=dirname(__DIR__,2);
$errores=[];
$js=file_get_contents($root.'/assets/js/actividades-usuario-historial.js');
$vista=file_get_contents($root.'/views/actividades/usuario_historial.php');
$css=file_get_contents($root.'/assets/css/usuario-historial.css');
$pagina=file_get_contents($root.'/app/Pages/usuario-historial.php');

foreach(["indexAxis: 'y'",'plugins: { legend:','scales: { x:','cutout:'] as $marca){if(!str_contains($js,$marca))$errores[]='Falta configuración compatible con Chart.js 4: '.$marca;}
foreach(['historialCalendarioRegistros','historialCalendarioStats','user-calendar-weekdays','user-calendar-grid','user-calendar-legend'] as $marca){if(!str_contains($js,$marca)&&!str_contains($vista,$marca))$errores[]='Falta estructura del calendario histórico: '.$marca;}
foreach(['.user-month-calendar','.user-calendar-day--con_registro','.user-calendar-day--laboral_pasado','.user-calendar-day--fin_semana','.user-calendar-day--feriado','.user-calendar-day--futuro'] as $clase){if(!str_contains($css,$clase))$errores[]='Falta estilo del calendario histórico: '.$clase;}
foreach(["'diasInfo' => \$dias_info","'mesActual' => \$mes_actual","'fechaHoy' => date('Y-m-d')"] as $marca){if(!str_contains($vista,$marca))$errores[]='Falta dato del calendario: '.$marca;}
if(!str_contains($pagina,"require_once 'includes/feriados_paraguay.php'"))$errores[]='El historial no usa el calendario oficial de feriados';
if(str_contains($vista,'diasSinRegistrosChart'))$errores[]='El historial todavía muestra los días como gráfico de barras';
if(!str_contains($vista,'actividades-usuario-historial.js?v=')||!str_contains($vista,'usuario-historial.css?v='))$errores[]='Los recursos del historial no invalidan caché';
foreach(['exportarHistorialPdf','pdfmake.min.js','vfs_fonts.js'] as $marca){if(!str_contains($vista,$marca))$errores[]='Falta integración PDF del historial: '.$marca;}
foreach(['Historial de actividad del usuario','Calendario de registros','Distribución de actividades del mes','Mis métricas históricas','Tendencia de los últimos 6 meses','Historial de metas mensuales','Historial Top 5','window.pdfMake.createPdf'] as $marca){if(!str_contains($js,$marca))$errores[]='Falta sección del PDF: '.$marca;}

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "UsuarioHistorialCharts: OK\n";
