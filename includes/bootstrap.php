<?php
require_once __DIR__.'/env.php';

if (!function_exists('app_log')) {
    function app_log(string $level, string $message, array $context=[]): void
    {
        $dir=dirname(__DIR__).'/logs';if(!is_dir($dir))@mkdir($dir,0750,true);
        foreach($context as$key=>$value)if(preg_match('/pass|secret|token|authorization|cookie/i',(string)$key))$context[$key]='[REDACTED]';
        $entry=['time'=>date(DATE_ATOM),'level'=>strtoupper($level),'message'=>$message,'context'=>$context];
        @file_put_contents($dir.'/app-'.date('Y-m-d').'.log',json_encode($entry,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES).PHP_EOL,FILE_APPEND|LOCK_EX);
    }
}

$bootstrapDebug=app_env_bool('APP_DEBUG',false);error_reporting(E_ALL);ini_set('display_errors',$bootstrapDebug?'1':'0');ini_set('display_startup_errors',$bootstrapDebug?'1':'0');ini_set('log_errors','1');ini_set('error_log',dirname(__DIR__).'/logs/php-error.log');date_default_timezone_set((string)app_env('APP_TIMEZONE','America/Asuncion'));
if(session_status()===PHP_SESSION_NONE){$https=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off');if(app_env_bool('TRUST_PROXY_HEADERS',false))$https=$https||strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO']??''))==='https';ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');ini_set('session.cookie_httponly','1');ini_set('session.cookie_samesite','Lax');session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$https,'httponly'=>true,'samesite'=>'Lax']);}
if(PHP_SAPI!=='cli'&&!headers_sent()){header('X-Content-Type-Options: nosniff');header('X-Frame-Options: SAMEORIGIN');header('Referrer-Policy: strict-origin-when-cross-origin');header('Permissions-Policy: camera=(), microphone=(), geolocation=()');}
set_exception_handler(function(Throwable $e)use($bootstrapDebug):void{app_log('critical','Excepción no controlada',['type'=>get_class($e),'message'=>$e->getMessage(),'file'=>$e->getFile(),'line'=>$e->getLine()]);if(PHP_SAPI==='cli'){fwrite(STDERR,($bootstrapDebug?(string)$e:'Error interno.').PHP_EOL);exit(1);}if(!headers_sent())http_response_code(500);echo $bootstrapDebug?'<pre>'.htmlspecialchars((string)$e,ENT_QUOTES,'UTF-8').'</pre>':'Error interno del sistema.';});
