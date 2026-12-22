<?php
require_once __DIR__.'/../app/Actividades/ActividadRoutes.php';
require_once __DIR__.'/registros_validacion_helper.php';
require_once __DIR__.'/../app/Actividades/RegistroRepository.php';
require_once __DIR__.'/../app/Actividades/RegistroAuditRepository.php';
require_once __DIR__.'/../app/Actividades/RegistroService.php';
require_once __DIR__.'/../app/Actividades/RegistroEstadisticaRepository.php';
require_once __DIR__.'/../app/Actividades/CrmActividadRepository.php';
require_once __DIR__.'/../app/Actividades/RegistroContextoRepository.php';
require_once __DIR__.'/../app/Actividades/UsuarioHistorialRepository.php';
require_once __DIR__.'/../app/Actividades/AgenteDashboardRepository.php';
require_once __DIR__.'/../app/Actividades/DetalladoDashboardRepository.php';
require_once __DIR__.'/../app/Actividades/DetalladoDashboardController.php';
function actividades_registro_repository(PDO $pdo):RegistroRepository{return new RegistroRepository($pdo);}
function actividades_registro_service(PDO $pdo):RegistroService{return new RegistroService($pdo,actividades_registro_repository($pdo),new RegistroAuditRepository($pdo));}
function actividades_estadisticas(PDO $pdo):RegistroEstadisticaRepository{return new RegistroEstadisticaRepository($pdo);}
function actividades_crm_repository(PDO $pdo):CrmActividadRepository{return new CrmActividadRepository($pdo);}
function actividades_registro_contexto(PDO $pdo):RegistroContextoRepository{return new RegistroContextoRepository($pdo);}
function actividades_usuario_historial(PDO $pdo):UsuarioHistorialRepository{return new UsuarioHistorialRepository($pdo);}
function actividades_agente_dashboard(PDO $pdo):AgenteDashboardRepository{return new AgenteDashboardRepository($pdo);}
