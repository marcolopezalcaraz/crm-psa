<?php
require __DIR__.'/../../includes/db.php';require_once __DIR__.'/../../includes/clientes_module.php';
$servicio=(int)$pdo->query('SELECT id FROM servicios WHERE activo=1 ORDER BY id LIMIT 1')->fetchColumn();if(!$servicio)throw new RuntimeException('La prueba necesita un servicio activo.');
$marca='CLI-'.bin2hex(random_bytes(5));$post=['ruc'=>$marca,'nombre'=>'Cliente temporal '.$marca,'telefono'=>'000','email'=>'cliente@example.test','estado'=>'Activo','servicios'=>[$servicio],'contactos_nombre'=>['Contacto temporal'],'contactos_email'=>['contacto@example.test']];
$pdo->beginTransaction();try{
 $svc=clientes_service($pdo);$id=$svc->crear($post);$repo=clientes_repository($pdo);$c=$repo->buscarPorId($id);if(!$c||$c['nombre']!==$post['nombre'])throw new RuntimeException('El alta no conservó los datos.');
 if(count($repo->servicios($id))!==1||count(contactos_cliente_listar($pdo,$id,CONTACTOS_ENTIDAD_CLIENTE))!==1)throw new RuntimeException('No se guardaron relaciones del cliente.');
 $post['id']=$id;$post['nombre'].=' editado';$post['estado']='Inactivo';$svc->actualizar($id,$post);$c=$repo->buscarPorId($id);if($c['nombre']!==$post['nombre']||$c['estado']!=='Inactivo')throw new RuntimeException('La edición falló.');
 try{$svc->crear($post);throw new RuntimeException('Se aceptó RUC duplicado.');}catch(InvalidArgumentException $e){}
 try{$svc->crear(array_merge($post,['ruc'=>$marca.'X','servicios'=>[]]));throw new RuntimeException('Se aceptó cliente sin servicios.');}catch(InvalidArgumentException $e){}
 $datos=clientes_controller($pdo)->datosDashboard();foreach(['total','activos','inactivos','servicios','clientes'] as $k)if(!array_key_exists($k,$datos))throw new RuntimeException("Falta {$k} en dashboard.");
 $estado=$svc->cambiarEstado($id,'archivar');$c=$repo->buscarPorId($id);if($estado!=='Inactivo'||$c['estado']!=='Inactivo')throw new RuntimeException('El archivado falló.');
 $estado=$svc->cambiarEstado($id,'reactivar');$c=$repo->buscarPorId($id);if($estado!=='Activo'||$c['estado']!=='Activo')throw new RuntimeException('La reactivación falló.');
 try{$svc->eliminar($id);throw new RuntimeException('Se eliminó un cliente con historial relacionado.');}catch(InvalidArgumentException $e){}
 echo "ClienteService: OK\n";
}finally{if($pdo->inTransaction())$pdo->rollBack();}
