<?php
$root=dirname(__DIR__,2);
$errores=[];
$js=file_get_contents($root.'/assets/js/actividades-usuario-graficos.js');
$vista=file_get_contents($root.'/views/actividades/usuario_dashboard.php');
$css=file_get_contents($root.'/assets/css/actividades-usuario-dashboard.css');

foreach(["indexAxis: 'y'",'precision: 0','stepSize: 1','cutout:','mostrarSinDatos']as$marca){if(!str_contains($js,$marca))$errores[]='Falta configuración Chart.js 4 del perfil: '.$marca;}
foreach(['chart-user-ranking','chart-user-hours','chart-user-doughnut']as$clase){if(!str_contains($vista,$clase)||!str_contains($css,'.'.$clase))$errores[]='Falta el contenedor responsive '.$clase;}
foreach(['calendarioRegistros','user-calendar-weekdays','user-calendar-grid','user-calendar-legend']as$marca){if(!str_contains($js,$marca)&&!str_contains($vista,$marca))$errores[]='Falta estructura del calendario mensual: '.$marca;}
foreach(['.user-month-calendar','.user-calendar-day--con_registro','.user-calendar-day--laboral_pasado','.user-calendar-day--fin_semana','.user-calendar-day--feriado','.user-calendar-day--futuro']as$clase){if(!str_contains($css,$clase))$errores[]='Falta estilo de calendario: '.$clase;}
if(!str_contains($vista,"'mesActual'=>\$mes_actual")||!str_contains($vista,"'fechaHoy'=>date('Y-m-d')"))$errores[]='El calendario depende de la zona horaria del navegador';
if(str_contains($vista,'diasSinRegistrosChart'))$errores[]='El calendario mensual todavía se renderiza como gráfico de barras';
if(!str_contains($vista,'actividades-usuario-graficos.js?v=')||!str_contains($vista,'actividades-usuario-dashboard.css?v='))$errores[]='Los recursos de gráficos no invalidan la caché';
if(str_contains($vista,'id="topActividadesChart" style=')||str_contains($vista,'id="diasSinRegistrosChart" style='))$errores[]='El dashboard todavía fija alturas directamente sobre los canvas';

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "UsuarioDashboardCharts: OK\n";
