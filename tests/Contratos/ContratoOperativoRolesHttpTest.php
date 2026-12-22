<?php

require __DIR__.'/../../includes/config.php';

$baseUrl=rtrim(getenv('CRM_TEST_BASE_URL')?:'http://127.0.0.1:8081','/');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($baseUrl,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true)){
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require __DIR__.'/../../includes/db.php';
$front=str_contains($baseUrl,':8081')||str_contains($baseUrl,'crm-public.localhost');
$marca=bin2hex(random_bytes(5));$password='Prueba-'.$marca;$usuarios=[];$cookies=[];

function solicitarRolContrato(string $url,string $cookie,?array $post=null):array
{
    $ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,
        CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_TIMEOUT=>20]);
    if($post!==null){curl_setopt($ch,CURLOPT_POST,true);curl_setopt($ch,CURLOPT_POSTFIELDS,http_build_query($post));}
    $body=(string)curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$error=curl_error($ch);curl_close($ch);
    return[$status,$body,$error];
}

try{
    foreach(['agente','usuario'] as $rol){
        $email="codex-contratos-{$rol}-{$marca}@example.test";$nombre=$rol==='agente'?'Administrador':'Usuario prueba contratos';
        $pdo->prepare('INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,?)')
            ->execute([$nombre,$email,password_hash($password,PASSWORD_DEFAULT),$rol]);
        $usuarios[]=$email;$cookie=tempnam(sys_get_temp_dir(),'crm-cookie-');$cookies[]=$cookie;
        [$status,$body,$error]=solicitarRolContrato($baseUrl.'/index.php',$cookie,['email'=>$email,'password'=>$password]);
        if($status!==200||$error!=='')throw new RuntimeException("Fallo login de {$rol}: HTTP {$status} {$error}");
        $ruta=$rol==='agente'?($front?'/contratos/asignaciones':'/contratos-asignaciones-dashboard.php'):($front?'/mis-asignaciones':'/usuario-contratos-asignaciones.php');
        $rutas=[$ruta];
        if($front)$rutas[]=$rol==='agente'?'/contratos-asignaciones-dashboard.php':'/usuario-contratos-asignaciones.php';
        foreach($rutas as $ruta){
            [$status,$body,$error]=solicitarRolContrato($baseUrl.$ruta,$cookie);
            if($status!==200||$error!==''||preg_match('/Fatal error|Uncaught (Error|Exception)|Parse error|<b>(?:Deprecated|Warning)<\/b>|(?:Deprecated|Warning):/i',$body)){
                throw new RuntimeException("Fallo acceso {$rol} a {$ruta}: HTTP {$status} {$error}");
            }
            if(str_contains($body,'name="password"')||str_contains($body,'Acceso denegado')||!str_contains($body,$rol==='agente'?'Asignación por Contrato':'Mis Contratos Asignados')){
                throw new RuntimeException("La ruta {$ruta} no muestra la pantalla esperada para {$rol}");
            }
        }
    }
    echo "ContratoOperativoRolesHTTP: OK\n";
}finally{
    foreach($usuarios as $email)$pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
    foreach($cookies as $cookie)if(is_file($cookie))unlink($cookie);
}
