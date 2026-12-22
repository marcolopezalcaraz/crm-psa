<?php

$root=dirname(__DIR__,2);
require_once $root.'/includes/db.php';
require_once $root.'/includes/usuarios_module.php';
require_once $root.'/includes/rbac_admin_module.php';
require_once $root.'/app/Http/RouteRegistry.php';
$errores=[];

if(RouteRegistry::resolve('usuarios')!=='app/Http/Actions/usuarios-catalogo.php')$errores[]='Falta el despacho interno de usuarios';
if(str_contains(file_get_contents($root.'/app/Http/Actions/usuarios-catalogo.php'),"accion==='eliminar'"))$errores[]='La acción todavía acepta eliminar usuarios';
if(str_contains(file_get_contents($root.'/app/Usuarios/UsuarioRepository.php'),'DELETE FROM users'))$errores[]='El repositorio todavía elimina usuarios';

$pdo->beginTransaction();
try{
    $email='codex-admin-'.bin2hex(random_bytes(5)).'@example.test';
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,rol,activo)VALUES('Prueba admin',?,?,0,'usuario',1)")->execute([$email,password_hash('Inicial123',PASSWORD_DEFAULT)]);
    $id=(int)$pdo->lastInsertId();
    $cargoJunior=(int)$pdo->query("SELECT id FROM cargos_profesionales WHERE nivel_jerarquico=10 AND activo=1 ORDER BY id LIMIT 1")->fetchColumn();
    if(!$cargoJunior)throw new RuntimeException('Falta el cargo Junior para probar usuarios.');
    usuarios_service($pdo)->guardar(['usuario_id'=>$id,'name'=>'Prueba admin','email'=>$email,'rol'=>'usuario','departamento_id'=>'','cargo_profesional_id'=>$cargoJunior,'password'=>'TemporalNueva123']);
    $usuario=usuarios_repository($pdo)->buscar($id);
    if(empty($usuario['debe_cambiar_password'])||!password_verify('TemporalNueva123',$usuario['password']))$errores[]='El cambio administrativo no obliga a cambiar la contraseña';
    try{usuarios_service($pdo)->guardar(['usuario_id'=>$id,'name'=>'Prueba admin','email'=>$email,'rol'=>'usuario','departamento_id'=>'','cargo_profesional_id'=>$cargoJunior,'password'=>'corta']);$errores[]='Acepta una contraseña administrativa corta';}catch(InvalidArgumentException $e){}

    $rol=(int)$pdo->query("SELECT id FROM roles WHERE name='admin' LIMIT 1")->fetchColumn();
    $permiso=(int)$pdo->query("SELECT id FROM permissions WHERE name='usuarios.manage' LIMIT 1")->fetchColumn();
    if($rol&&$permiso){try{rbac_admin_service($pdo)->cambiar($rol,$permiso,false);$errores[]='Permite retirar usuarios.manage del rol admin';}catch(InvalidArgumentException $e){}}
}catch(Throwable $e){$errores[]=$e->getMessage();}
finally{if($pdo->inTransaction())$pdo->rollBack();}

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "UsuarioAdministracion: OK\n";
