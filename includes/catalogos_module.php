<?php
require_once __DIR__.'/../app/Catalogos/ActividadCatalogoService.php';
require_once __DIR__.'/../app/Catalogos/ServicioCatalogoService.php';
require_once __DIR__.'/../app/Catalogos/CatalogoRoutes.php';
require_once __DIR__.'/../app/Catalogos/CatalogoAdministrativoService.php';
function actividad_catalogo_service(PDO $pdo): ActividadCatalogoService { return new ActividadCatalogoService($pdo); }
function servicio_catalogo_service(PDO $pdo): ServicioCatalogoService { return new ServicioCatalogoService($pdo); }
function catalogo_administrativo_service(PDO$pdo,string$tipo):CatalogoAdministrativoService{return new CatalogoAdministrativoService($pdo,$tipo);}
