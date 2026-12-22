<?php
require_once dirname(__DIR__,2).'/app/Notificaciones/NotificationRoutes.php';
require_once dirname(__DIR__,2).'/app/Http/RouteRegistry.php';

function notificationAssert(bool $condition,string $message):void{if(!$condition)throw new RuntimeException($message);}
notificationAssert(NotificationRoutes::dashboard()==='/notificaciones','Debe utilizar el dashboard limpio.');
notificationAssert(NotificationRoutes::marcarLeida()==='/notificaciones/marcar-leida','Debe utilizar el endpoint limpio.');
foreach(['notificaciones'=>'app/Notificaciones/AdminDashboardController.php','notificaciones/configuracion'=>'app/Notificaciones/ConfigController.php','notificaciones/marcar-leida'=>'app/Notificaciones/MarkReadAction.php'] as$route=>$entry){notificationAssert(RouteRegistry::resolve($route)===$entry,"Ruta {$route} inválida.");}
foreach(['admin-notificaciones-dashboard.php','admin-configuracion-notificaciones.php','marcar_notificacion_leida.php']as$oldEntry){notificationAssert(!is_file(dirname(__DIR__,2).'/'.$oldEntry),"El wrapper {$oldEntry} todavía existe.");notificationAssert(RouteRegistry::resolve($oldEntry)===null,"La URL histórica {$oldEntry} todavía se despacha.");}
$admin=file_get_contents(dirname(__DIR__,2).'/app/Notificaciones/AdminDashboardController.php');$config=file_get_contents(dirname(__DIR__,2).'/app/Notificaciones/ConfigController.php');
notificationAssert(!str_contains($admin,'Location: index-dashboard.php')&&!str_contains($config,'Location: index-dashboard.php'),'Notificaciones conserva una redirección relativa al inicio.');
notificationAssert(str_contains($admin,'AuthRoutes::inicio()')&&str_contains($config,'AuthRoutes::inicio()'),'Notificaciones no usa la ruta canónica de inicio.');
notificationAssert(RouteRegistry::resolve('cron_notificaciones.php')===null,'Un cron no puede resolverse como ruta pública.');
notificationAssert(RouteRegistry::resolve('ejecutar_cron_manual.php')===null,'El ejecutor manual no puede ser público.');
echo "NotificationRoutesTest OK\n";
