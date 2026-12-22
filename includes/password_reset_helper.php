<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/auth_module.php';
const PASSWORD_RESET_DURACION_MINUTOS=30;
const PASSWORD_RESET_MAX_SOLICITUDES_HORA=3;
function password_reset_ip_cliente():string{return substr((string)($_SERVER['REMOTE_ADDR']??''),0,45);}
function password_reset_solicitar(PDO$pdo,string$email,string$ip):bool{return password_reset_service($pdo)->solicitar($email,$ip);}
function password_reset_buscar_token(PDO$pdo,string$token):?array{return password_reset_service($pdo)->buscar($token);}
function password_reset_consumir(PDO$pdo,string$token,string$passwordNueva):bool{return password_reset_service($pdo)->consumir($token,$passwordNueva,$passwordNueva);}
