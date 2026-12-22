<?php

require dirname(__DIR__,2).'/includes/config.php';
$base=rtrim(getenv('CRM_TEST_BASE_URL')?:'http://127.0.0.1:8081','/');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($base,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true)){
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require dirname(__DIR__,2).'/includes/db.php';

$suffix=bin2hex(random_bytes(5));$email="codex-auth-http-{$suffix}@example.test";$password='Prueba-'.$suffix;$cookies=[];
$request=static function(string$url,string$cookie,?array$post=null):array{
    $curl=curl_init($url);curl_setopt_array($curl,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_HEADER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>20]);
    if($post!==null){curl_setopt($curl,CURLOPT_POST,true);curl_setopt($curl,CURLOPT_POSTFIELDS,http_build_query($post));}
    $response=(string)curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_RESPONSE_CODE);$error=curl_error($curl);curl_close($curl);
    return[$status,$response,$error];
};
$assertResponse=static function(string$route,array$result,array$statuses,string$needle=''):void{
    [$status,$response,$error]=$result;
    if($error!==''||!in_array($status,$statuses,true)||($needle!==''&&!str_contains($response,$needle)))throw new RuntimeException("Fallo {$route}: HTTP {$status} {$error}");
};

try{
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,'admin')")->execute(['Administrador',$email,password_hash($password,PASSWORD_DEFAULT)]);
    foreach([['/acceso','Iniciar Sesión'],['/recuperar-password','Recuperar'],['/restablecer-password','Restablecer'],['/acceso-denegado','Acceso No Autorizado']] as[$route,$needle]){
        $cookie=tempnam(sys_get_temp_dir(),'crm-auth-public-');$cookies[]=$cookie;
        $assertResponse($route,$request($base.$route,$cookie),[200],$needle);
    }
    foreach([['/acceso','/salir']] as[$login,$logout]){
        $cookie=tempnam(sys_get_temp_dir(),'crm-auth-session-');$cookies[]=$cookie;
        $result=$request($base.$login,$cookie,['email'=>$email,'password'=>$password]);
        $assertResponse($login,$result,[302,303],'Location: /inicio');
        $result=$request($base.$logout,$cookie);
        $assertResponse($logout,$result,[302,303],'Location: /acceso');
    }
    foreach(['/index.php','/solicitar-recuperacion.php','/restablecer-password.php','/unauthorized.php','/logout.php'] as$oldRoute){
        $cookie=tempnam(sys_get_temp_dir(),'crm-auth-retired-');$cookies[]=$cookie;
        $assertResponse($oldRoute,$request($base.$oldRoute,$cookie),[404]);
    }
    echo "AuthRoutesHTTP: OK\n";
}finally{
    $pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
    foreach($cookies as$cookie)if(is_file($cookie))unlink($cookie);
}
