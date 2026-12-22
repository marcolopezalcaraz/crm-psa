<?php

require __DIR__.'/../../includes/config.php';

$base=rtrim(getenv('CRM_TEST_BASE_URL')?:'http://127.0.0.1:8081','/');
if(!in_array(DB_HOST,['localhost','127.0.0.1','::1'],true)||!in_array(parse_url($base,PHP_URL_HOST),['localhost','127.0.0.1','crm-public.localhost'],true)){
    throw new RuntimeException('Esta prueba solo puede ejecutarse contra la base y el servidor locales.');
}
require __DIR__.'/../../includes/db.php';

$suffix=bin2hex(random_bytes(5));
$email="codex-estadisticas-{$suffix}@example.test";
$password='Prueba-'.$suffix;
$cookie=tempnam(sys_get_temp_dir(),'crm-stats-');

$request=static function(string $url,?array $post=null)use($cookie):array{
    $curl=curl_init($url);
    curl_setopt_array($curl,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>20]);
    if($post!==null){curl_setopt($curl,CURLOPT_POST,true);curl_setopt($curl,CURLOPT_POSTFIELDS,http_build_query($post));}
    $body=(string)curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_RESPONSE_CODE);$error=curl_error($curl);curl_close($curl);
    return[$status,$body,$error];
};

try{
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,'admin')")
        ->execute(['Administrador',$email,password_hash($password,PASSWORD_DEFAULT)]);
    [$status,,$error]=$request($base.'/acceso',['email'=>$email,'password'=>$password]);
    if($status!==200||$error!=='')throw new RuntimeException("Fallo login: HTTP {$status} {$error}");
    foreach(['/contratos/estadisticas','/contratos-estadisticas.php'] as $route){
        [$status,$body,$error]=$request($base.$route);
        if($status!==200||$error!==''||!str_contains($body,'Estadísticas de Contratos')||str_contains($body,'name="password"')){
            $detalle=trim(substr(strip_tags($body),0,500));
            throw new RuntimeException("Fallo {$route}: HTTP {$status} {$error} {$detalle}");
        }
    }
    echo "ContratoEstadisticasHTTP: OK\n";
}finally{
    $pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
    if(is_file($cookie))unlink($cookie);
}
