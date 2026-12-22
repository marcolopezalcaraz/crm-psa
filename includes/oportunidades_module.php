<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadRoutes.php';
require_once __DIR__.'/crm_flujo_helper.php';
require_once __DIR__.'/oportunidades_campos_propuesta_helper.php';
require_once __DIR__.'/oportunidades_notificaciones_helper.php';
require_once __DIR__.'/documentos_oportunidad_helper.php';
require_once __DIR__.'/contactos_cliente_helper.php';
require_once __DIR__.'/oportunidades_envios_helper.php';
require_once __DIR__.'/oportunidades_conversion_helper.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadConfig.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadValidator.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadRepository.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadService.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadController.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadDocumentoService.php';
require_once __DIR__.'/email_service.php';
require_once __DIR__.'/../app/Oportunidades/OportunidadDocumentoEmailService.php';
function oportunidades_repository(PDO $pdo):OportunidadRepository{return new OportunidadRepository($pdo);}
function oportunidades_service(PDO $pdo):OportunidadService{$r=oportunidades_repository($pdo);return new OportunidadService($pdo,$r,new OportunidadValidator());}
function oportunidades_controller(PDO $pdo):OportunidadController{$r=oportunidades_repository($pdo);return new OportunidadController(new OportunidadService($pdo,$r,new OportunidadValidator()),$r);}
function oportunidades_documentos_service(PDO $pdo):OportunidadDocumentoService{$r=oportunidades_repository($pdo);return new OportunidadDocumentoService($pdo,$r);}
function oportunidades_documentos_email_service(PDO $pdo):OportunidadDocumentoEmailService{$r=oportunidades_repository($pdo);return new OportunidadDocumentoEmailService($pdo,$r);}
