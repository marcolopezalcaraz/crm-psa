<?php
$root=dirname(__DIR__,3);require_once $root.'/includes/bootstrap.php';require_once $root.'/includes/db.php';require_once $root.'/includes/AuthMiddleware.php';require_once $root.'/includes/catalogos_module.php';
$configuraciones=[
 'categoria'=>['permiso'=>'categorias.manage','titulo'=>'Categorías','singular'=>'Categoría','id'=>'categoria_id','ruta'=>'categorias','uso'=>'Servicios'],
 'ente'=>['permiso'=>'entes.manage','titulo'=>'Entes','singular'=>'Ente','id'=>'ente_id','ruta'=>'entes','uso'=>'Clientes'],
 'rubro'=>['permiso'=>'rubros.manage','titulo'=>'Rubros','singular'=>'Rubro','id'=>'rubro_id','ruta'=>'rubros','uso'=>'Clientes'],
];
if(!isset($tipo_catalogo,$configuraciones[$tipo_catalogo]))throw new RuntimeException('Configuración de catálogo inválida.');$catalogo_config=$configuraciones[$tipo_catalogo];$auth=new AuthMiddleware();$auth->requirePermission($catalogo_config['permiso']);$user_id=$auth->getUserId();$user_name=$auth->getUserName();$user_role=$auth->getUserRole();$service=catalogo_administrativo_service($pdo,$tipo_catalogo);$mensaje_error='';$mensaje_exito='';
try{if($_SERVER['REQUEST_METHOD']==='POST'){$accion=(string)($_POST['accion']??'guardar');$mensaje_exito=$accion==='alternar'?$service->alternar((int)($_POST[$catalogo_config['id']]??0)):$service->guardar($_POST);}}catch(Throwable$e){error_log('Catálogo '.$tipo_catalogo.': '.$e->getMessage());$mensaje_error=$e instanceof InvalidArgumentException?$e->getMessage():'No se pudo procesar el registro.';}
$editar=filter_input(INPUT_GET,'editar',FILTER_VALIDATE_INT);$registro_editar=$editar?$service->buscar($editar):null;if($editar&&!$registro_editar)$mensaje_error='El registro solicitado no existe.';$registros=$service->listar();$include_datatables=true;$page_title='Gestión de '.$catalogo_config['titulo'];require $root.'/views/catalogos/administrativo.php';
