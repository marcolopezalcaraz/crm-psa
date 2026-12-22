<?php
$root=dirname(__DIR__,2);require_once $root.'/includes/db.php';require_once $root.'/includes/auth_module.php';require_once $root.'/includes/usuarios_module.php';require_once $root.'/includes/rbac_admin_module.php';$errors=[];
$pdo->beginTransaction();
try{
    $email='codex-auth-'.bin2hex(random_bytes(5)).'@example.test';$hash=password_hash('Temporal123',PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,rol,activo) VALUES('Usuario prueba',?,?,1,'usuario',1)")->execute([$email,$hash]);$id=(int)$pdo->lastInsertId();
    $auth=auth_service($pdo);if(!$auth->autenticar($email,'Temporal123'))$errors[]='No autentica un hash válido';if($auth->autenticar($email,'incorrecta'))$errors[]='Acepta una contraseña incorrecta';
    try{$auth->cambiarPasswordObligatorio($id,'corta','corta');$errors[]='Acepta una contraseña débil';}catch(InvalidArgumentException$e){}
    $auth->cambiarPasswordObligatorio($id,'NuevaClave123','NuevaClave123');if(!$auth->autenticar($email,'NuevaClave123'))$errors[]='No permite ingresar con la contraseña actualizada';
    $usuario=auth_repository($pdo)->buscarPorId($id);if(!empty($usuario['debe_cambiar_password']))$errors[]='No completa el cambio obligatorio';
    $token=bin2hex(random_bytes(32));$pdo->prepare('INSERT INTO password_reset_tokens(user_id,token_hash,expires_at) VALUES(?,?,DATE_ADD(NOW(),INTERVAL 30 MINUTE))')->execute([$id,hash('sha256',$token)]);$reset=password_reset_service($pdo);if(!$reset->buscar($token))$errors[]='No encuentra un token vigente';try{$reset->consumir($token,'corta','corta');$errors[]='El restablecimiento acepta una contraseña débil';}catch(InvalidArgumentException$e){}if(!$reset->consumir($token,'ClaveReset123','ClaveReset123'))$errors[]='No consume un token vigente';if($reset->buscar($token))$errors[]='El token continúa vigente después de usarlo';if(!$auth->autenticar($email,'ClaveReset123'))$errors[]='No permite ingresar con la contraseña restablecida';
    foreach(['admin'=>'/inicio','agente'=>'/dashboard-actividades','usuario'=>'/mi-dashboard']as$rol=>$destino)if($auth->destinoPorRol($rol)!==$destino)$errors[]="Destino incorrecto para {$rol}";
    $usuarios=usuarios_service($pdo);$mensaje=$usuarios->alternar($id,999999);if(strpos($mensaje,'desactivado')===false)$errors[]='No deriva el estado actual al desactivar';if(auth_service($pdo)->usuarioActivo($id))$errors[]='Un usuario desactivado conserva acceso';
    try{$usuarios->alternar($id,$id);$errors[]='Permite desactivar el usuario actual';}catch(InvalidArgumentException$e){}
    $rbac=rbac_admin_service($pdo);$datos=$rbac->dashboard();foreach(['roles','permissions','role_permissions','permissions_by_module']as$k)if(!array_key_exists($k,$datos))$errors[]="Falta {$k} en RBAC";
}catch(Throwable$e){$errors[]=$e->getMessage();}finally{if($pdo->inTransaction())$pdo->rollBack();}
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL);exit(1);}echo "UsuarioAuthService: OK\n";
