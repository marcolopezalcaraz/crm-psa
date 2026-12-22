<?php
require_once __DIR__.'/usuarios_acceso_helper.php';
require_once __DIR__.'/../app/Usuarios/UsuarioRoutes.php';
require_once __DIR__.'/../app/Usuarios/UsuarioRepository.php';
require_once __DIR__.'/../app/Usuarios/UsuarioService.php';
require_once __DIR__.'/../app/Usuarios/PerfilUsuarioService.php';
require_once __DIR__.'/../app/Usuarios/PerfilUsuarioRoutes.php';
require_once __DIR__.'/auth_module.php';
require_once __DIR__.'/../app/Security/SecurityAuditRepository.php';
function usuarios_repository(PDO$pdo):UsuarioRepository{return new UsuarioRepository($pdo);}
function usuarios_service(PDO$pdo):UsuarioService{return new UsuarioService($pdo,usuarios_repository($pdo),new SecurityAuditRepository($pdo));}
function perfil_usuario_service(PDO$pdo):PerfilUsuarioService{return new PerfilUsuarioService(auth_service($pdo),dirname(__DIR__).'/storage/private/usuarios');}
