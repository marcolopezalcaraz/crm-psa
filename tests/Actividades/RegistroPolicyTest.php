<?php
$root=dirname(__DIR__,2);require_once $root.'/includes/db.php';require_once $root.'/includes/actividades_module.php';$errors=[];$service=actividades_registro_service($pdo);$hoy=date('Y-m-d');$ayer=date('Y-m-d',strtotime('-1 day'));
$casos=[
    [['fecha_actividad'=>$hoy,'asignacion_estado'=>'en_progreso','ejecucion_estado'=>'en_progreso'],true,'Registro abierto de hoy'],
    [['fecha_actividad'=>$ayer,'asignacion_estado'=>'en_progreso','ejecucion_estado'=>'en_progreso'],false,'Registro anterior'],
    [['fecha_actividad'=>$hoy,'asignacion_estado'=>'completada','ejecucion_estado'=>'en_progreso'],false,'Asignación completada'],
    [['fecha_actividad'=>$hoy,'asignacion_estado'=>'en_progreso','ejecucion_estado'=>'completada'],false,'Ejecución completada'],
];
foreach($casos as[$registro,$esperado,$nombre])if($service->puedeModificar($registro,true)['permitido']!==$esperado)$errors[]=$nombre;
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL);exit(1);}echo "RegistroPolicy: OK\n";
