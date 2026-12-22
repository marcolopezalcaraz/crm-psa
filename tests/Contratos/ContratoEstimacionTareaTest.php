<?php
$root=dirname(__DIR__,2);
require_once $root.'/includes/contratos_asignaciones_helper.php';
$errores=[];

$menor=contratos_asignaciones_resumen_estimacion_tarea(8,5,'completada');
if($menor['color']!=='success'||$menor['etiqueta']!=='Dentro de estimación'||abs($menor['diferencia']+3)>0.01)$errores[]='No identifica una tarea completada por debajo de la estimación';

$mayor=contratos_asignaciones_resumen_estimacion_tarea(8,9,'completada');
if($mayor['color']!=='danger'||$mayor['etiqueta']!=='Estimación excedida'||abs($mayor['diferencia']-1)>0.01)$errores[]='No identifica una tarea que excedió la estimación';

$curso=contratos_asignaciones_resumen_estimacion_tarea(8,5,'en_progreso');
if($curso['color']!=='info'||$curso['etiqueta']!=='En curso'||abs($curso['porcentaje']-62.5)>0.01)$errores[]='No calcula el consumo de una tarea en curso';

$limite=contratos_asignaciones_resumen_estimacion_tarea(8,7,'en_progreso');
if($limite['color']!=='warning'||$limite['etiqueta']!=='Próxima al límite')$errores[]='No advierte cuando una tarea se aproxima al límite';

$alcanzado=contratos_asignaciones_resumen_estimacion_tarea(8,8,'en_progreso');
if($alcanzado['color']!=='warning'||$alcanzado['etiqueta']!=='Límite alcanzado')$errores[]='No distingue una tarea que consumió exactamente su estimación';

$sinHoras=contratos_asignaciones_resumen_estimacion_tarea(8,0,'completada');
if($sinHoras['color']!=='warning'||$sinHoras['etiqueta']!=='Completada sin horas')$errores[]='Una tarea completada sin horas aparece indebidamente como eficiente';

$sinEstimacion=contratos_asignaciones_resumen_estimacion_tarea(null,2,'en_progreso');
if($sinEstimacion['tiene_estimacion']||$sinEstimacion['etiqueta']!=='Sin estimación')$errores[]='No contempla tareas sin estimación';

foreach([
    $root.'/views/contratos/usuario_asignaciones.php',
    $root.'/views/contratos/ejecucion_ver.php',
    $root.'/views/contratos/asignacion_ver.php',
]as$vista){if(!str_contains(file_get_contents($vista),'_resumen_estimacion_tarea.php'))$errores[]='Falta el indicador de estimación en '.basename($vista);}

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "ContratoEstimacionTarea: OK\n";
