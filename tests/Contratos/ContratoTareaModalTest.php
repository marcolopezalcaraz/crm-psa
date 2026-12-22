<?php
$root=dirname(__DIR__,2);
$errores=[];
$ejecucion=file_get_contents($root.'/views/contratos/ejecucion_ver.php');
$usuario=file_get_contents($root.'/views/contratos/usuario_asignaciones.php');
$crear=file_get_contents($root.'/views/contratos/asignacion_crear.php');
$editar=file_get_contents($root.'/views/contratos/asignacion_editar.php');
$detalle=file_get_contents($root.'/views/contratos/asignacion_ver.php');
$crearAction=file_get_contents($root.'/app/Http/Actions/contratos-asignacion-crear.php');
$editarAction=file_get_contents($root.'/app/Http/Actions/contratos-asignacion-editar.php');
$detalleAction=file_get_contents($root.'/app/Http/Actions/contratos-asignacion-ver.php');
$modal=file_get_contents($root.'/views/contratos/_modal_gestion_tarea.php');
$js=file_get_contents($root.'/assets/js/contratos-tarea-gestion-modal.js');

foreach(['Nueva tarea contractual','Detalle de tarea contractual','Editar tarea contractual']as$titulo){if(!str_contains($ejecucion,'data-modal-title="'.$titulo.'"'))$errores[]='La ejecución no abre en modal: '.$titulo;}
if(!str_contains($usuario,'data-modal-title="Detalle de tarea contractual"'))$errores[]='El ojo de Mis tareas contractuales no abre el detalle en modal';
foreach(['_modal_gestion_tarea.php','contratos-tarea-gestion-modal.js']as$marca){if(!str_contains($usuario,$marca))$errores[]='Mis tareas contractuales no integra '.$marca;}
if(!str_contains($usuario,'title="Actualizar tarea"'))$errores[]='La edición dejó de estar conectada al modal de actualización';
foreach([$crear,$editar,$detalle]as$vista){if(!str_contains($vista,'contrato-task-modal-document'))$errores[]='Una vista de tarea no contempla el modo modal';}
if(!str_contains($crear,'name="modal"')||!str_contains($editar,'name="modal"'))$errores[]='Los formularios no conservan el modo modal al guardar';
foreach([$crearAction,$editarAction]as$action){if(!str_contains($action,'contrato-tarea-guardada'))$errores[]='Un guardado no informa al modal que debe cerrarse';}
if(!str_contains($detalleAction,'$auth->isAdmin() && !$modal'))$errores[]='El detalle modal todavía expone el resumen económico administrativo';
foreach(['modalGestionTareaContractual','iframeGestionTareaContractual']as$marca){if(!str_contains($modal,$marca))$errores[]='Falta '.$marca.' en el modal reutilizable';}
foreach(["url.searchParams.set('modal','1')","modal.on('hidden.bs.modal'",'event.origin!==window.location.origin']as$marca){if(!str_contains($js,$marca))$errores[]='El controlador del modal no contiene '.$marca;}
foreach(["searchParams.get('tarea_id')",'boton.closest(\'tr\')','boton.click()']as$marca){if(!str_contains($js,$marca))$errores[]='La navegación directa no contiene '.$marca;}

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "ContratoTareaModal: OK\n";
