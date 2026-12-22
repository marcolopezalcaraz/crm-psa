<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/contratos_codigo_helper.php';
require_once __DIR__.'/../app/Contratos/ContratoRoutes.php';
require_once __DIR__.'/contratos_economia_module.php';
require_once __DIR__.'/cliente_servicios_helper.php';
require_once __DIR__.'/../app/Contratos/ContratoConfig.php';
require_once __DIR__.'/../app/Contratos/ContratoValidator.php';
require_once __DIR__.'/../app/Contratos/ContratoRepository.php';
require_once __DIR__.'/../app/Contratos/ContratoService.php';
require_once __DIR__.'/../app/Contratos/ContratoArchivoService.php';
require_once __DIR__.'/../app/Contratos/ContratoController.php';
require_once __DIR__.'/contratos_asignaciones_helper.php';
require_once __DIR__.'/registros_validacion_helper.php';
require_once __DIR__.'/../app/Contratos/ContratoAsignacionRepository.php';
require_once __DIR__.'/../app/Contratos/ContratoAsignacionService.php';
require_once __DIR__.'/../app/Contratos/ContratoTareaCatalogoRepository.php';
require_once __DIR__.'/../app/Contratos/ContratoTareaCatalogoService.php';
require_once __DIR__.'/../app/Contratos/ContratoEjecucionConfig.php';
require_once __DIR__.'/../app/Contratos/ContratoTaskPolicy.php';
require_once __DIR__.'/../app/Contratos/ContratoEjecucionRepository.php';
require_once __DIR__.'/../app/Contratos/ContratoEjecucionService.php';
require_once __DIR__.'/../app/Actividades/RegistroAuditRepository.php';
require_once __DIR__.'/../app/Contratos/ContratoRegistroService.php';
require_once __DIR__.'/../app/Contratos/ContratoConsultaRepository.php';
require_once __DIR__.'/../app/Contratos/ContratoEstadisticaRepository.php';
function contratos_service(PDO $pdo):ContratoService{$r=new ContratoRepository($pdo);return new ContratoService($pdo,$r,new ContratoValidator(),new ContratoEjecucionRepository($pdo));}
function contratos_controller(PDO $pdo):ContratoController{$r=new ContratoRepository($pdo);return new ContratoController($r,new ContratoService($pdo,$r,new ContratoValidator(),new ContratoEjecucionRepository($pdo)));}
function contratos_asignacion_service(PDO $pdo):ContratoAsignacionService{$r=new ContratoAsignacionRepository($pdo);return new ContratoAsignacionService($pdo,$r);}
function contratos_tareas_catalogo_repository(PDO $pdo):ContratoTareaCatalogoRepository{return new ContratoTareaCatalogoRepository($pdo);}
function contratos_tareas_catalogo_service(PDO $pdo):ContratoTareaCatalogoService{return new ContratoTareaCatalogoService(contratos_tareas_catalogo_repository($pdo));}
function contratos_ejecucion_service(PDO $pdo):ContratoEjecucionService{$r=new ContratoEjecucionRepository($pdo);return new ContratoEjecucionService($pdo,$r);}
function contratos_ejecucion_repository(PDO $pdo):ContratoEjecucionRepository{return new ContratoEjecucionRepository($pdo);}
function contratos_registro_service(PDO $pdo):ContratoRegistroService{$r=new ContratoAsignacionRepository($pdo);return new ContratoRegistroService($pdo,$r,new RegistroAuditRepository($pdo));}
function contratos_consultas(PDO $pdo):ContratoConsultaRepository{return new ContratoConsultaRepository($pdo);}
function contratos_estadisticas_repository(PDO $pdo):ContratoEstadisticaRepository{return new ContratoEstadisticaRepository($pdo);}
