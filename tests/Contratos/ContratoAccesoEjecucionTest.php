<?php
$root=dirname(__DIR__,2);$errores=[];
$service=file_get_contents($root.'/app/Contratos/ContratoAsignacionService.php');
$registro=file_get_contents($root.'/app/Contratos/ContratoRegistroService.php');
$ejecucionRepo=file_get_contents($root.'/app/Contratos/ContratoEjecucionRepository.php');
$vistaAlta=file_get_contents($root.'/views/contratos/asignacion_crear.php');
$vistaEjecucion=file_get_contents($root.'/views/contratos/ejecucion_ver.php');
$vistaUsuario=file_get_contents($root.'/views/contratos/usuario_asignaciones.php');
$vistaCreacion=file_get_contents($root.'/views/contratos/ejecuciones.php');
$helper=file_get_contents($root.'/includes/contratos_asignaciones_helper.php');
$contratoService=file_get_contents($root.'/app/Contratos/ContratoService.php');
$altaContrato=file_get_contents($root.'/app/Http/Actions/contratos-agregar.php');
$edicionContrato=file_get_contents($root.'/app/Http/Actions/contratos-editar.php');

if(!str_contains($service,'habilitarUsuario'))$errores[]='Falta el flujo para habilitar usuarios en la ejecución';
foreach(['actividad_id'=>"'actividad_id' => null",'horas_estimadas'=>"'horas_estimadas' => null"] as $campo=>$patron)if(!str_contains($service,$patron))$errores[]="La habilitación técnica no mantiene {$campo} vacío";
if(!str_contains($registro,"\$esTarea ? null")||!str_contains($registro,"(int)(\$post['actividad_id'] ?? 0)"))$errores[]='El registro no separa la tarea contractual de la actividad general';
if(!str_contains($ejecucionRepo,'public function registros'))$errores[]='La ejecución no consulta sus actividades cargadas';
foreach(['tarea_catalogo_id','responsables_ids[]','fecha_inicio','fecha_limite','horas_estimadas'] as$campo)if(!str_contains($vistaAlta,$campo))$errores[]="La planificación contractual no incluye {$campo}";
if(!str_contains($vistaEjecucion,'Actividades cargadas en esta ejecución'))$errores[]='La ejecución no muestra las actividades reales';
if(!str_contains($vistaUsuario,'Presupuesto excedido'))$errores[]='El usuario no ve la desviación del presupuesto';
if(!str_contains($vistaCreacion,'usuarios_ejecucion[]')||!str_contains($vistaEjecucion,'usuarios_ejecucion[]'))$errores[]='Los participantes no se seleccionan al crear y editar la ejecución';
foreach(['id="modalNuevaEjecucion"','data-target="#modalNuevaEjecucion"','modal-dialog-scrollable','Ejecuciones existentes'] as$marca)if(!str_contains($vistaCreacion,$marca))$errores[]="La gestión de ejecuciones no usa el nuevo flujo modal: {$marca}";
if(strpos($vistaCreacion,'Ejecuciones existentes')>strpos($vistaCreacion,'id="modalNuevaEjecucion"'))$errores[]='Las ejecuciones existentes deben presentarse antes que el formulario de creación';
if(str_contains($vistaCreacion,'Nueva ejecución adicional #'))$errores[]='El título del formulario conserva una numeración técnica innecesaria';
if(!str_contains($vistaCreacion,'Descripción / objetivo <span class="text-muted">(opcional)</span>')||preg_match('/name="descripcion"[^>]*required/', $vistaCreacion))$errores[]='La descripción de la ejecución todavía figura como obligatoria';
if(str_contains(file_get_contents($root.'/app/Contratos/ContratoEjecucionService.php'),'Describa el objetivo de la ejecución adicional.'))$errores[]='El servidor todavía exige la descripción de la ejecución';
foreach(['Ejecución principal','Ejecución adicional','participantes_total'] as$marca)if(!str_contains($vistaCreacion,$marca)&&!str_contains($ejecucionRepo,$marca))$errores[]="Las ejecuciones no se distinguen correctamente: {$marca}";
if(!str_contains($ejecucionRepo,'tieneSuperposicion')||!str_contains(file_get_contents($root.'/app/Contratos/ContratoEjecucionService.php'),'validarSuperposicion'))$errores[]='Las ejecuciones no validan períodos superpuestos';
$ejecucionConfig=file_get_contents($root.'/app/Contratos/ContratoEjecucionConfig.php');$ejecucionService=file_get_contents($root.'/app/Contratos/ContratoEjecucionService.php');$registroContrato=file_get_contents($root.'/app/Contratos/ContratoRegistroService.php');$migracionPausa=file_get_contents($root.'/sql/contratos_ejecuciones_pausa.sql');
foreach(['pausada','admiteHoras'] as$marca)if(!str_contains($ejecucionConfig,$marca))$errores[]="La configuración no contempla la pausa: {$marca}";
foreach(['iniciarPausa','cerrarPausa','pausa_motivo'] as$marca)if(!str_contains($ejecucionService,$marca)&&!str_contains($ejecucionRepo,$marca))$errores[]="Falta auditoría de pausa: {$marca}";
if(!str_contains($registroContrato,'no admite nuevas horas')||!str_contains($migracionPausa,'contratos_ejecuciones_pausas'))$errores[]='La pausa no bloquea horas o no tiene migración de auditoría';
if(str_contains($vistaEjecucion,'Habilitar usuario'))$errores[]='La ejecución todavía ofrece habilitar usuarios en un paso separado';
$vistaDetalle=file_get_contents($root.'/views/contratos/asignacion_ver.php');$vistaDashboard=file_get_contents($root.'/views/contratos/asignaciones_dashboard.php');
foreach(['Leyenda de acciones','Gestionar ejecuciones','Ver seguimiento operativo','Ver detalle del contrato'] as$marca)if(!str_contains($vistaDashboard,$marca))$errores[]="El dashboard contractual no explica sus acciones: {$marca}";
foreach(['Participantes del contrato','Cargo profesional','Ver actividad','Tareas contractuales','Esta información es de solo lectura','id="registrosHoras"'] as$marca)if(!str_contains($vistaDetalle,$marca))$errores[]="El seguimiento contractual no presenta la separación operativa esperada: {$marca}";
if(str_contains($vistaDetalle,'Participantes y actividades cargadas')||str_contains($vistaDetalle,'<th>Acceso</th>'))$errores[]='El resumen de participantes todavía expone accesos técnicos';
$accionAsignacion=(string)file_get_contents($root.'/app/Http/Actions/contratos-asignacion-ver.php');
if(!str_contains($accionAsignacion,'GROUP BY r.user_id'))$errores[]='Las horas de participantes no se agregan por usuario';
if(!str_contains($accionAsignacion,'LEFT JOIN cargos_profesionales cp')||!str_contains($accionAsignacion,'cp.nombre AS cargo_profesional'))$errores[]='El resumen de participantes no consulta el cargo profesional';
$accionParticipante=(string)file_get_contents($root.'/app/Http/Actions/contratos-asignacion-participante.php');
$vistaParticipante=(string)file_get_contents($root.'/views/contratos/asignacion_participante.php');
foreach(["requirePermission('contratos_asignaciones.view')",'contratos_asignaciones_exigir_acceso_contrato','ca.tipo = \'tarea\'','r.user_id = ?'] as$marca)if(!str_contains($accionParticipante,$marca))$errores[]="La consulta individual del participante no está protegida o filtrada: {$marca}";
if(str_contains($accionParticipante,'e.orden_ejecucion'))$errores[]='La actividad del participante intenta ordenar por una columna de ejecución inexistente';
foreach(['Actividad del participante','Ejecuciones en las que participa','Tareas contractuales asignadas','Registros de horas'] as$marca)if(!str_contains($vistaParticipante,$marca))$errores[]="La nueva vista del participante está incompleta: {$marca}";
foreach(['exportarActividadParticipantePdf','actividadParticipantePdfData','assets/lib/pdfmake/pdfmake.min.js','contratos-participante-pdf.js'] as$marca)if(!str_contains($vistaParticipante,$marca))$errores[]="La actividad del participante no ofrece el informe PDF ejecutivo: {$marca}";
$pdfParticipante=(string)file_get_contents($root.'/assets/js/contratos-participante-pdf.js');
foreach(['INFORME DE ACTIVIDAD CONTRACTUAL','logo','Ejecuciones en las que participa','Tareas contractuales asignadas','Registros de horas','Russell Bedford Paraguay - Informe interno'] as$marca)if(!str_contains($pdfParticipante,$marca))$errores[]="El PDF ejecutivo del participante está incompleto: {$marca}";
if(str_contains($vistaDetalle,'asignacionEditar')||str_contains($vistaDashboard,'asignacionEditar'))$errores[]='El responsable todavía puede editar el estado de una carga desde las vistas operativas';
if(str_contains($helper,'max(0, round($presupuestadas - $cargadas'))$errores[]='El control de horas todavía oculta los excesos';
if(!str_contains($helper,"ca_h.tipo = 'tarea'")||!str_contains($helper,"ca_h.cancelacion_horas = 'excluir'"))$errores[]='El consumo contractual no distingue tareas de accesos al excluir horas';
if(!str_contains($contratoService,'crearEjecucionPrincipalSiCorresponde')
    || !str_contains($contratoService,'existeParaContrato($contratoId)')
    || !str_contains($contratoService,'sincronizarParticipantes($ejecucionId'))$errores[]='El contrato vigente no crea una ejecución principal idempotente con sus participantes';
if(!str_contains($contratoService,"ContratoConfig::VIGENTES")
    || !str_contains($contratoService,"'periodo_desde'=>\$d['fecha_inicio']")
    || !str_contains($contratoService,"'periodo_hasta'=>\$d['fecha_fin_estimada']"))$errores[]='La ejecución automática no respeta estado y fechas del contrato';
if(!str_contains($altaContrato,'(int)$user_id')||!str_contains($edicionContrato,'(int)$user_id'))$errores[]='El alta o la activación no identifica al actor que crea la ejecución automática';
if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}echo "ContratoAccesoEjecucion: OK\n";
