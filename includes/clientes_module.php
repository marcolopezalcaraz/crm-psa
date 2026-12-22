<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/contactos_cliente_helper.php';
require_once __DIR__.'/../app/Clientes/ClienteRoutes.php';
require_once __DIR__.'/../app/Clientes/ClienteConfig.php';
require_once __DIR__.'/../app/Clientes/ClienteValidator.php';
require_once __DIR__.'/../app/Clientes/ClienteRepository.php';
require_once __DIR__.'/../app/Clientes/ClienteService.php';
require_once __DIR__.'/../app/Clientes/ClienteController.php';
require_once __DIR__.'/../app/Clientes/ClienteCatalogoService.php';
require_once __DIR__.'/cliente_servicios_helper.php';
require_once __DIR__.'/../app/Clientes/ClienteReporteRepository.php';
require_once __DIR__.'/../app/Clientes/ClienteReporteService.php';
require_once __DIR__.'/../app/Clientes/ClienteServiciosService.php';
function clientes_repository(PDO $pdo):ClienteRepository{return new ClienteRepository($pdo);}
function clientes_service(PDO $pdo):ClienteService{$r=clientes_repository($pdo);return new ClienteService($pdo,$r,new ClienteValidator());}
function clientes_controller(PDO $pdo):ClienteController{$r=clientes_repository($pdo);return new ClienteController($pdo,new ClienteService($pdo,$r,new ClienteValidator()),$r);}
function clientes_catalogo_service(PDO$pdo):ClienteCatalogoService{return new ClienteCatalogoService($pdo);}
function clientes_reporte_service(PDO $pdo):ClienteReporteService{return new ClienteReporteService(new ClienteReporteRepository($pdo));}
function clientes_servicios_service(PDO $pdo):ClienteServiciosService{return new ClienteServiciosService($pdo);}
