<?php
$root=dirname(__DIR__,2);$errores=[];require_once $root.'/app/Http/RouteRegistry.php';require_once $root.'/app/Actividades/ActividadRoutes.php';
if(RouteRegistry::resolve('actividades/registrar')!=='app/Http/Actions/registrar-actividad.php')$errores[]='Falta el despacho interno del registro unificado';
foreach([
    'mi-dashboard'=>'app/Dashboards/UsuarioDashboardController.php',
    'dashboard-actividades'=>'app/Dashboards/AgenteDashboardController.php',
    'perfil'=>'app/Actividades/ProfileDashboardController.php',
    'perfil/admin'=>'app/Actividades/ProfileDashboardController.php',
    'perfil/historial'=>'app/Pages/usuario-historial.php',
    'perfil/calendario'=>'app/Pages/calendario-actividades.php',
    'actividades/detallado'=>'app/Pages/detallado-dashboard.php',
    'actividades/detallado/admin'=>'app/Pages/admin-detallado-dashboard.php',
    'actividades/registros'=>'app/Dashboards/RegistrosDashboardController.php',
    'actividades/registros/admin'=>'app/Dashboards/AdminRegistrosDashboardController.php',
    'actividades/eliminar'=>'app/Http/Actions/eliminar-actividad.php',
    'actividades/enviar-email'=>'app/Operations/enviar_actividades_email.php',
    'actividades/registro/contexto'=>'app/Http/Endpoints/get_registro_actividad_contexto.php',
    'actividades/registro/detalle'=>'app/Http/Endpoints/get_actividad_detalle.php',
    'actividades/catalogo/buscar'=>'app/Http/Endpoints/get_actividades.php',
    'actividades/calendario/datos'=>'app/Http/Endpoints/get_actividades_calendario.php',
]as$ruta=>$entrada)if(RouteRegistry::resolve($ruta)!==$entrada)$errores[]="La ruta {$ruta} no despacha directamente a {$entrada}";
$accion=file_get_contents($root.'/app/Http/Actions/registrar-actividad.php');foreach(['contratos_registro_service','actividades_registro_service']as$servicio)if(!str_contains($accion,$servicio))$errores[]="El formulario no delega en {$servicio}";
$vista=file_get_contents($root.'/views/actividades/registrar.php');foreach(['tipo_registro','contrato_asignacion_id','usuarios_ejecucion']as$texto)if($texto==='usuarios_ejecucion')continue;elseif(!str_contains($vista,$texto))$errores[]="Falta {$texto} en el formulario unificado";
foreach(['views/actividades/usuario_dashboard.php','views/actividades/profile.php','views/actividades/calendario.php']as$archivo){$c=file_get_contents($root.'/'.$archivo);if(!str_contains($c,'ActividadRoutes::registrar'))$errores[]="{$archivo} no usa el registro unificado";}
foreach(['views/actividades/usuario_dashboard.php','views/actividades/profile.php','views/actividades/calendario.php']as$archivo){if(!str_contains(file_get_contents($root.'/'.$archivo),'btn-registro-unificado'))$errores[]="{$archivo} no abre el formulario mediante el modal compartido";}
$modales=file_get_contents($root.'/views/components/modals.php').file_get_contents($root.'/views/components/actividad-registro-modal.php');if(!str_contains($modales,'modalRegistroUnificado')||!str_contains($modales,'formRegistroUnificado')||str_contains($modales,'iframeRegistroUnificado'))$errores[]='Falta el modal nativo compartido de registro';
if(!str_contains($modales,'<select name="mes" id="aru_mes"')||str_contains($modales,'<input type="text" name="mes" id="aru_mes"'))$errores[]='El mes del formulario de carga todavía permite texto libre';
foreach(['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre']as$mesNombre)if(!str_contains($modales,"'{$mesNombre}'"))$errores[]="Falta {$mesNombre} en la lista de meses";
$modalJs=file_get_contents($root.'/assets/js/actividad-modal-unificado.js');if(!str_contains($modalJs,'X-Requested-With')||!str_contains($modalJs,'finally'))$errores[]='El modal no guarda por AJAX o no recupera el estado del botón';if(!str_contains($modalJs,'Actividad agregada exitosamente.')||!str_contains($modalJs,"searchParams.set('success', '1')"))$errores[]='El alta no conserva el toast de éxito después de recargar';
foreach(['Principal','Adicional #','periodo_desde','periodo_hasta'] as$marca)if(!str_contains($modalJs,$marca)&&!str_contains($vista,$marca))$errores[]="El registro no distingue las ejecuciones por tipo y período: {$marca}";
if(!str_contains($modalJs,'${tipo} | ${periodo} | ${ejecucion.numero_contrato} | ${ejecucion.cliente_nombre}'))$errores[]='El desplegable modal no presenta ejecución, período, contrato y cliente en ese orden';
if(str_contains($modalJs,'ejecucion.ejecucion_descripcion'))$errores[]='El desplegable modal todavía concatena la descripción extensa';
$contextoRepo=file_get_contents($root.'/app/Actividades/RegistroContextoRepository.php');if(!str_contains($contextoRepo,'e.periodo_desde<=CURDATE()')||!str_contains($contextoRepo,'e.periodo_hasta>=CURDATE()'))$errores[]='El modal no limita las ejecuciones al período de la fecha actual';
if(!str_contains($contextoRepo,'e.estado ejecucion_estado')||str_contains($contextoRepo,"NOT IN('pausada','completada','cancelada')"))$errores[]='El contexto no incluye el estado de las ejecuciones pausadas';
if(!str_contains($modalJs,"ejecucion.ejecucion_estado === 'pausada' ? '⏸ PAUSADO | '"))$errores[]='El desplegable no identifica visualmente las ejecuciones pausadas';
if(!str_contains($modalJs,'class="aru-ejecucion-pausada" disabled'))$errores[]='El desplegable permite seleccionar una ejecución pausada o no la resalta';
$contratoRegistro=file_get_contents($root.'/app/Contratos/ContratoRegistroService.php');if(!str_contains($contratoRegistro,"fecha de la actividad es anterior")||!str_contains($contratoRegistro,"fecha de la actividad es posterior"))$errores[]='El backend no valida que las horas pertenezcan al período de la ejecución';
$horarioJs=file_get_contents($root.'/assets/js/actividad-horario-validacion.js');if(!str_contains($horarioJs,'El horario mezcla horas normales y extras')||!str_contains($modalJs,'validarHorario()'))$errores[]='El modal no valida el horario antes de enviarlo';if(!str_contains($horarioJs,"Serán: ")||!str_contains($horarioJs,'calculo.normales')||!str_contains($horarioJs,'calculo.extras'))$errores[]='El modal no presenta el cálculo de horas en tiempo real';
$editView=file_get_contents($root.'/views/actividades/_profile_modales_edicion.php');$editJs=file_get_contents($root.'/assets/js/actividades-profile-edicion.js');$service=file_get_contents($root.'/app/Actividades/RegistroService.php');$repo=file_get_contents($root.'/app/Actividades/RegistroRepository.php');if(!str_contains($editView,'edit_contrato_asignacion_id')||!str_contains($editJs,'cambiarEjecucionEdicion'))$errores[]='La edición no permite corregir la ejecución/contrato';if(!str_contains($service,'asignacionHabilitadaUsuario')||!str_contains($repo,'contrato_asignacion_id=?'))$errores[]='El backend no valida o no actualiza la vinculación contractual';
if(str_contains($editJs,'Promise.all'))$errores[]='La edición dispara consultas autenticadas en paralelo y puede invalidar la sesión durante su rotación';
if(!str_contains($editJs,'leerJson')||!str_contains($editJs,'La sesión venció'))$errores[]='La edición no controla respuestas HTML o sesiones vencidas antes de interpretar JSON';
if(!str_contains($editJs,"id('modal_departamento_id').addEventListener('change'")||!str_contains($editJs,"id('modal_departamento_id').value"))$errores[]='El buscador de actividades de edición no aplica el departamento elegido en el modal';
$actividadesEndpoint=file_get_contents($root.'/app/Http/Endpoints/get_actividades.php');if(!str_contains($actividadesEndpoint,'descripcion, departamento_id'))$errores[]='La búsqueda de actividades no devuelve el departamento de la opción elegida';
$consulta=file_get_contents($root.'/views/contratos/usuario_asignaciones.php');foreach(['eliminar_registro_contrato','editar_registro_contrato','formCargarHorasContrato']as$accion)if(str_contains($consulta,$accion))$errores[]="Asignación por contrato todavía permite {$accion}";
$dashboardUsuario=file_get_contents($root.'/views/actividades/usuario_dashboard.php');
if(str_contains($dashboardUsuario,'assets/js/actividades-usuario-dashboard.js'))$errores[]='El dashboard de usuario todavía carga el JavaScript monolítico anterior';
foreach(['modalRegistrarActividad','modalBuscadorClientes','modalBuscadorActividades']as$modalAntiguo)if(str_contains($dashboardUsuario,$modalAntiguo))$errores[]="El dashboard conserva el modal antiguo {$modalAntiguo}";
$graficos=file_get_contents($root.'/assets/js/actividades-usuario-graficos.js');foreach(['topActividadesChart','topClientesChart','horasClienteChart','actividadesTipoChart','calendarioRegistros']as$grafico)if(!str_contains($graficos,$grafico))$errores[]="Falta inicializar {$grafico}";
$perfil=file_get_contents($root.'/views/actividades/profile.php');
if(str_contains($perfil,'assets/js/actividades-profile.js'))$errores[]='Perfil todavía carga el JavaScript monolítico anterior';
foreach(['assets/js/actividades-profile-graficos.js','assets/js/actividades-profile-edicion.js']as$recurso)if(!str_contains($perfil,$recurso))$errores[]="Perfil no carga {$recurso}";
if(str_contains($perfil,'modalRegistrarActividad'))$errores[]='Perfil todavía conserva el formulario antiguo de creación';
if(!str_contains($consulta,'btn-registro-unificado')||!str_contains($consulta,'modalRegistroUnificado'))$errores[]='Mis asignaciones no permite abrir el registro unificado de actividades';
if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}echo "RegistroUnificado: OK\n";
