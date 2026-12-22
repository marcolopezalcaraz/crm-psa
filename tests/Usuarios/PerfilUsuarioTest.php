<?php

$root=dirname(__DIR__,2);
require_once $root.'/app/Http/RouteRegistry.php';

foreach([
    'app/Usuarios/PerfilUsuarioService.php','app/Usuarios/PerfilUsuarioRoutes.php',
    'app/Http/Actions/perfil-actualizar.php','app/Http/Endpoints/perfil-foto.php','views/components/user-profile-modal.php',
    'assets/css/user-profile-modal.css','assets/js/user-profile-modal.js','storage/private/.htaccess',
]as$file)assert(is_file($root.'/'.$file),"Falta {$file}");

assert(RouteRegistry::resolve('perfil/configuracion')==='app/Http/Actions/perfil-actualizar.php');
assert(RouteRegistry::resolve('perfil/foto')==='app/Http/Endpoints/perfil-foto.php');
assert(RouteRegistry::resolve('perfil-actualizar.php')===null);
assert(RouteRegistry::resolve('perfil-foto.php')===null);

$action=file_get_contents($root.'/app/Http/Actions/perfil-actualizar.php');
$photoEndpoint=file_get_contents($root.'/app/Http/Endpoints/perfil-foto.php');
$service=file_get_contents($root.'/app/Usuarios/PerfilUsuarioService.php');
$modal=file_get_contents($root.'/views/components/user-profile-modal.php');
$topbar=file_get_contents($root.'/views/navigation/topbar.php');
$profileView=file_get_contents($root.'/views/actividades/profile.php');
$userDashboard=file_get_contents($root.'/views/actividades/usuario_dashboard.php');
assert(str_contains($action,'validateCSRFToken'));
assert(str_contains($service,'is_uploaded_file'));
assert(str_contains($service,'FILEINFO_MIME_TYPE'));
assert(str_contains($service,'MAX_PHOTO_BYTES=2097152'));
assert(str_contains(file_get_contents($root.'/includes/usuarios_module.php'),"storage/private/usuarios"),'La foto debe guardarse en el almacenamiento canónico');
assert(str_contains($service,"['image/jpeg','image/png','image/webp']"));
assert(str_contains($photoEndpoint,'ob_start()'),'El endpoint debe capturar cualquier salida previa al binario');
assert(str_contains($photoEndpoint,'ob_end_clean()'),'El endpoint debe limpiar la salida antes de servir la imagen');
assert(str_contains($photoEndpoint,"img/undraw_profile.svg"),'Debe usar el avatar predeterminado cuando no hay foto');
assert(str_contains($modal,'password_actual'));
assert(str_contains($modal,'data-target="#userProfileModal"')===false);
assert(str_contains($topbar,'data-target="#userProfileModal"'));
assert(str_contains($topbar,'js-user-profile-intro-configure'),'Falta el acceso contextual para configurar el perfil');
assert(str_contains($topbar,'Ahora podés agregar tu foto y cambiar tu contraseña'),'El aviso no explica la nueva función');
assert(str_contains($topbar,"this.src='img/undraw_profile.svg'"),'El topbar necesita fallback si la foto no responde');
assert(str_contains($profileView,'page-hero__avatar js-user-profile-image'),'La cabecera de Mi perfil debe mostrar la foto actual');
assert(str_contains($profileView,"this.src='img/undraw_profile.svg'"),'La cabecera de Mi perfil necesita el avatar predeterminado');
assert(str_contains($userDashboard,'page-hero__avatar js-user-profile-image'),'El dashboard del usuario debe mostrar la foto actual');
assert(str_contains($userDashboard,"this.src='img/undraw_profile.svg'"),'El dashboard del usuario necesita el avatar predeterminado');
assert(!str_contains($modal,'name="email"'),'El usuario no debe poder cambiar por sí mismo el correo de acceso');
assert(!str_contains($modal,'name="nombre"'),'El usuario no debe poder cambiar por sí mismo el nombre visible');
assert(str_contains($modal,'id="userProfileName" readonly'),'El nombre visible debe presentarse como solo lectura');
$profileScript=file_get_contents($root.'/assets/js/user-profile-modal.js');
assert(str_contains($profileScript,"crm.profile-tools-intro.v1"),'El aviso debe recordar que ya fue visto');
assert(str_contains($profileScript,"localStorage.setItem"),'El aviso debe mostrarse una sola vez');

echo "PerfilUsuarioTest OK\n";
