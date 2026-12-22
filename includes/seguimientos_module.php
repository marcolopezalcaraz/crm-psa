<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/../app/Seguimientos/SeguimientoRoutes.php';
require_once __DIR__.'/../app/Clientes/ClienteRoutes.php';
require_once __DIR__.'/../app/Seguimientos/SeguimientoRepository.php';
require_once __DIR__.'/../app/Seguimientos/SeguimientoService.php';
function seguimientos_repository(PDO$pdo):SeguimientoRepository{return new SeguimientoRepository($pdo);}
function seguimientos_service(PDO$pdo):SeguimientoService{return new SeguimientoService(seguimientos_repository($pdo));}
