<?php
$root=dirname(__DIR__,2);require $root.'/includes/rbac_config.php';$errors=[];
$esperados=['admin'=>true,'agente'=>true,'usuario'=>false];foreach($esperados as$rol=>$puede){$actual=in_array('registros.view',$DEFAULT_PERMISSIONS[$rol]??[],true);if($actual!==$puede)$errors[]="Permiso registros.view inesperado para {$rol}";}
foreach(['admin','agente','usuario'] as$rol)foreach(['actividades.edit','actividades.delete'] as$p)if(!in_array($p,$DEFAULT_PERMISSIONS[$rol]??[],true))$errors[]="Falta {$p} para {$rol}";
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL);exit(1);}echo "RegistroRoles: OK\n";
