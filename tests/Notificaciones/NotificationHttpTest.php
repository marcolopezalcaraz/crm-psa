<?php
require __DIR__.'/../../includes/config.php';
$base=rtrim(getenv('CRM_TEST_BASE_URL')?:'http://127.0.0.1:8081','/');$front=str_contains($base,':8081')||str_contains($base,'crm-public.localhost');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($base,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true))throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
require __DIR__.'/../../includes/db.php';
$marca=bin2hex(random_bytes(5));$email="codex-notificaciones-{$marca}@example.test";$password='Prueba-'.$marca;$cookie=tempnam(sys_get_temp_dir(),'crm-notif-');$userId=0;
function notificationRequest(string$url,string$cookie,?array$post=null):array{$c=curl_init($url);curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>20]);if($post!==null){curl_setopt($c,CURLOPT_POST,true);curl_setopt($c,CURLOPT_POSTFIELDS,http_build_query($post));}$body=(string)curl_exec($c);$status=(int)curl_getinfo($c,CURLINFO_RESPONSE_CODE);$error=curl_error($c);curl_close($c);return[$status,$body,$error];}
function notificationPage(array$r,string$context):string{[$status,$body,$error]=$r;if($status!==200||$error!==''||preg_match('/Fatal error|Uncaught (Error|Exception)|Parse error|<b>(?:Deprecated|Warning)<\/b>|(?:Deprecated|Warning):/i',$body)){$detalle=trim(preg_replace('/\s+/',' ',strip_tags($body)));throw new RuntimeException("Fallo {$context}: HTTP {$status} {$error} ".substr($detalle,0,500));}return$body;}
try{
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol)VALUES(?,?,?,0,1,'admin')")->execute(['Prueba notificaciones',$email,password_hash($password,PASSWORD_DEFAULT)]);$userId=(int)$pdo->lastInsertId();
    notificationPage(notificationRequest($base.($front?'/acceso':'/index.php'),$cookie,['email'=>$email,'password'=>$password]),'login');
    $dashboard=$front?'/notificaciones':'/admin-notificaciones-dashboard.php';$config=$front?'/notificaciones/configuracion':'/admin-configuracion-notificaciones.php';$read=$front?'/notificaciones/marcar-leida':'/marcar_notificacion_leida.php';
    notificationPage(notificationRequest($base.$dashboard,$cookie),'dashboard');
    notificationPage(notificationRequest($base.$config,$cookie),'configuración');
    if($front){notificationPage(notificationRequest($base.'/admin-notificaciones-dashboard.php',$cookie),'dashboard histórico');notificationPage(notificationRequest($base.'/admin-configuracion-notificaciones.php',$cookie),'configuración histórica');}
    notificationPage(notificationRequest($base.$config,$cookie,['email_activo'=>1,'dashboard_activo'=>1,'recordatorios_activo'=>1,'actividades_activo'=>1,'sistema_activo'=>1,'frecuencia_email'=>'diario','hora_email_diario'=>'09:00','dia_email_semanal'=>'lunes']),'guardar configuración');
    [$status,$json,$error]=notificationRequest($base.$read,$cookie,['notificacion_id'=>PHP_INT_MAX]);$payload=json_decode($json,true);if($status!==200||$error!==''||!is_array($payload)||($payload['success']??true)!==false)throw new RuntimeException('El endpoint de lectura no respondió JSON válido.');
    if($front){[$status,$json,$error]=notificationRequest($base.'/marcar_notificacion_leida.php',$cookie,['notificacion_id'=>PHP_INT_MAX]);$payload=json_decode($json,true);if($status!==200||$error!==''||!is_array($payload)||($payload['success']??true)!==false)throw new RuntimeException('El endpoint histórico de lectura no respondió JSON válido.');}
    echo "NotificationHTTP: OK\n";
}finally{
    if($userId>0){try{$pdo->prepare('DELETE FROM configuracion_notificaciones WHERE user_id=?')->execute([$userId]);}catch(Throwable $e){}$pdo->prepare('DELETE FROM users WHERE id=?')->execute([$userId]);}
    if(is_file($cookie))unlink($cookie);
}
