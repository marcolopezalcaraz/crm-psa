<?php
// Incluir dependencias RBAC
require_once 'includes/db.php';
require_once 'includes/rbac_config.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/actividades_module.php';

// Inicializar middleware de autenticación
$auth = new AuthMiddleware();

// Verificar permisos para el perfil (todos los roles pueden acceder)
$auth->requirePermission('perfil.view');

// Obtener información del usuario
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();

// Configuración para el componente head
$page_title = 'Calendario de Actividades | Russell Bedford Paraguay';
$page_description = 'Calendario interactivo de actividades del usuario';
$include_fullcalendar = true;
require dirname(__DIR__, 2).'/views/actividades/calendario.php';
