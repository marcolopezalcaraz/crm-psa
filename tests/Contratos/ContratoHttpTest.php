<?php

require __DIR__.'/../../includes/config.php';

$baseUrl=rtrim(getenv('CRM_TEST_BASE_URL')?:'http://127.0.0.1:8081','/');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($baseUrl,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true)){
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require __DIR__.'/../../includes/db.php';
require_once __DIR__.'/../../app/Http/RouteRegistry.php';
$marca=bin2hex(random_bytes(5));$email="codex-contratos-{$marca}@example.test";$password='Prueba-'.$marca;
$cookie=tempnam(sys_get_temp_dir(),'crm-cookie-');

function solicitarContrato(string $url,string $cookie,?array $post=null):array
{
    $ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,
        CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>20]);
    if($post!==null){curl_setopt($ch,CURLOPT_POST,true);curl_setopt($ch,CURLOPT_POSTFIELDS,http_build_query($post));}
    $body=(string)curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$error=curl_error($ch);curl_close($ch);
    return[$status,$body,$error];
}

try{
    $pdo->prepare("INSERT INTO users (name,email,password,debe_cambiar_password,activo,rol) VALUES (?,?,?,0,1,'admin')")
        ->execute(['Administrador',$email,password_hash($password,PASSWORD_DEFAULT)]);
    [$status,$body,$error]=solicitarContrato($baseUrl.'/acceso',$cookie,['email'=>$email,'password'=>$password]);
    if($status!==200||$error!=='')throw new RuntimeException("Fallo el login HTTP: {$status} {$error}");
    $rutas=['/contratos','/contratos/nuevo','/contratos/asignaciones','/contratos/estadisticas'];
    $contratoId=(int)$pdo->query('SELECT id FROM contratos ORDER BY id LIMIT 1')->fetchColumn();
    if($contratoId>0){
        $rutas[]='/contratos/editar?id='.$contratoId;
        $rutas[]='/contratos/ver?id='.$contratoId;
        $rutas[]='/contratos/eliminar?id='.$contratoId;
        $rutas[]='/contratos/resumen?id='.$contratoId;
        $rutas[]='/contratos/ejecuciones?contrato_id='.$contratoId;
        $rutas[]='/contratos/asignaciones/usuarios?contrato_id='.$contratoId;
    }
    $ejecucionId=(int)$pdo->query('SELECT id FROM contratos_ejecuciones ORDER BY id LIMIT 1')->fetchColumn();
    if($ejecucionId>0)$rutas[]='/contratos/ejecuciones/ver?id='.$ejecucionId;
    $asignacionId=(int)$pdo->query('SELECT id FROM contratos_asignaciones ORDER BY id LIMIT 1')->fetchColumn();
    if($asignacionId>0)$rutas[]='/contratos/asignaciones/ver?id='.$asignacionId;
    foreach($rutas as $ruta){
        [$status,$body,$error]=solicitarContrato($baseUrl.$ruta,$cookie);
        $patron='/Fatal error|Uncaught (Error|Exception)|Parse error|<b>(?:Deprecated|Warning)<\/b>|(?:Deprecated|Warning):/i';
        $coincidencia=preg_match($patron,$body,$match)?($match[0]??'error PHP'):'';
        $statusEsperado = str_contains($ruta, '/contratos/resumen') ? [200, 404]
            : (str_contains($ruta, '/contratos/asignaciones/usuarios') ? [200, 403] : [200]);
        if(!in_array($status,$statusEsperado,true)||$error!==''||$coincidencia!=='')throw new RuntimeException("Fallo {$ruta}: HTTP {$status} {$error} {$coincidencia}");
        if(str_contains($body,'name="password"')||str_contains($body,'Acceso denegado'))throw new RuntimeException("La ruta {$ruta} no conservó el acceso autenticado");
        // El resumen devuelve HTML para un modal; solo el selector de usuarios devuelve JSON.
        if(str_contains($ruta,'/contratos/asignaciones/usuarios') && $status === 200){
            $datos=json_decode($body,true,512,JSON_THROW_ON_ERROR);
            if(!is_array($datos)||isset($datos['error']))throw new RuntimeException("Respuesta JSON inválida en {$ruta}");
        }
    }
    echo "ContratoHTTP: OK (".count($rutas)." rutas)\n";
}finally{
    $pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
    if(is_file($cookie))unlink($cookie);
}
