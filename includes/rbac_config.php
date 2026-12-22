<?php
/**
 * Configuración del Sistema RBAC
 * Archivo de configuración central para el sistema de permisos
 */

// Configuración general del sistema RBAC
define('RBAC_ENABLED', true);
define('RBAC_CACHE_ENABLED', false); // Cambiar a true en producción con Redis/Memcached
define('RBAC_CACHE_DURATION', 300); // 5 minutos
define('RBAC_SESSION_TIMEOUT', 3600); // 1 hora

// Configuración de logging
define('RBAC_LOG_ENABLED', true);
define('RBAC_LOG_LEVEL', 'INFO'); // DEBUG, INFO, WARNING, ERROR

// Configuración de permisos por defecto
$DEFAULT_PERMISSIONS = [
    'admin' => [
        'dashboard.view', 'dashboard.admin', 'dashboard.agente', 'dashboard.usuario',
        'clientes.view', 'clientes.create', 'clientes.edit', 'clientes.delete', 'clientes.catalogo',
        'prospectos.view', 'prospectos.create', 'prospectos.edit', 'prospectos.delete',
        'oportunidades.view', 'oportunidades.create', 'oportunidades.edit', 'oportunidades.delete',
        'contratos.view', 'contratos.create', 'contratos.edit', 'contratos.delete',
        'contactos.view', 'contactos.create', 'contactos.edit', 'contactos.delete',
        'conversiones.view', 'conversiones.create', 'conversiones.edit', 'conversiones.delete',
        'seguimiento.view', 'seguimiento.create', 'seguimiento.edit', 'seguimiento.delete',
        'actividades.view', 'actividades.create', 'actividades.edit', 'actividades.delete', 'actividades.catalogo',
        'contratos_asignaciones.view', 'contratos_asignaciones.create', 'contratos_asignaciones.edit', 'contratos_asignaciones.delete',
        'usuarios.view', 'usuarios.create', 'usuarios.edit', 'usuarios.delete', 'usuarios.manage',
        'servicios.view', 'servicios.create', 'servicios.edit', 'servicios.delete', 'servicios.catalogo',
        'categorias.manage', 'entes.manage', 'rubros.manage',
        'perfil.view', 'perfil.edit',
        'registros.view', 'detallado.view',
        'pm.view', 'pm.proyectos.create', 'pm.proyectos.edit', 'pm.proyectos.delete', 'pm.tareas.manage'
    ],
    'agente' => [
        'dashboard.view', 'dashboard.agente',
        'detallado.view',
        'registros.view',
        'actividades.view', 'actividades.create', 'actividades.edit', 'actividades.delete', 'actividades.catalogo',
        'clientes.view', 'clientes.create', 'clientes.edit', 'clientes.catalogo',
        'contactos.view', 'contactos.create', 'contactos.edit',
        'contratos_asignaciones.view', 'contratos_asignaciones.create', 'contratos_asignaciones.edit', 'contratos_asignaciones.delete',
        'perfil.view', 'perfil.edit',
        'pm.view', 'pm.proyectos.create', 'pm.proyectos.edit', 'pm.proyectos.delete', 'pm.tareas.manage'
    ],
    'usuario' => [
        'dashboard.view', 'dashboard.usuario',
        'actividades.view', 'actividades.edit', 'actividades.delete',
        'contactos.view', 'contactos.create', 'contactos.edit',
        'contratos_asignaciones.view',
        'perfil.view', 'perfil.edit',
        'pm.view', 'pm.tareas.manage'
    ]
];

// Configuración de páginas y sus permisos requeridos
$PAGE_PERMISSIONS = [
    // Dashboard
    'index-dashboard.php' => ['dashboard.admin'],
    'agente-dashboard.php' => ['dashboard.agente'],
    'usuario-dashboard.php' => ['dashboard.usuario'],
    'crm-dashboard.php' => ['dashboard.view'],
    'detallado-dashboard.php' => ['detallado.view'],
    
    // Clientes
    'clientes-dashboard.php' => ['clientes.view'],
    'clientes-catalogo.php' => ['clientes.catalogo'],
    'clientes_agregar-dashboard.php' => ['clientes.create'],
    'clientes_editar-dashboard.php' => ['clientes.edit'],
    'clientes-potenciales-dashboard.php' => ['prospectos.view'],
    'clientes-potenciales-agregar.php' => ['prospectos.create'],
    'clientes-potenciales-editar.php' => ['prospectos.edit'],
    'clientes-potenciales-ver.php' => ['prospectos.view'],
    'clientes-potenciales-eliminar.php' => ['prospectos.delete'],
    
    // Oportunidades
    'oportunidades-dashboard.php' => ['oportunidades.view'],
    'oportunidades-propuestas.php' => ['oportunidades.view'],
    'oportunidades-agregar.php' => ['oportunidades.create'],
    'oportunidades-editar.php' => ['oportunidades.edit'],
    'oportunidades-eliminar.php' => ['oportunidades.delete'],
    
    // Contratos
    'contratos-dashboard.php' => ['contratos.view'],
    'contratos-agregar.php' => ['contratos.create'],
    'contratos-editar.php' => ['contratos.edit'],
    'contratos-detalle.php' => ['contratos.view'],
    
    // Contactos
    'contactos-dashboard.php' => ['contactos.view'],
    'contactos-agregar.php' => ['contactos.create'],
    'contactos-editar.php' => ['contactos.edit'],
    
    // Conversiones
    'conversiones-dashboard.php' => ['conversiones.view'],
    'conversiones-agregar.php' => ['conversiones.create'],
    'conversiones-editar.php' => ['conversiones.edit'],
    
    // Seguimiento
    'seguimiento-dashboard.php' => ['seguimiento.view'],
    'seguimiento-agregar.php' => ['seguimiento.create'],
    'seguimiento-editar.php' => ['seguimiento.edit'],
    'seguimiento-ver.php' => ['seguimiento.view'],
    
    // Actividades
    'actividades-dashboard.php' => ['actividades.view'],
    'actividades-catalogo.php' => ['actividades.catalogo'],
    'editar-actividad-dashboard.php' => ['actividades.edit'],
    
    // Asignación por contrato
    'contratos-asignaciones-dashboard.php' => ['contratos_asignaciones.view'],
    'contratos-ejecuciones.php' => ['contratos_asignaciones.view'],
    'contratos-ejecucion-ver.php' => ['contratos_asignaciones.view'],
    'contratos-asignacion-crear.php' => ['contratos_asignaciones.create'],
    'contratos-asignacion-editar.php' => ['contratos_asignaciones.edit'],
    'contratos-asignacion-eliminar.php' => ['contratos_asignaciones.delete'],
    'contratos-asignacion-ver.php' => ['contratos_asignaciones.view'],
    'usuario-contratos-asignaciones.php' => ['contratos_asignaciones.view'],
    'contratos-tareas-catalogo.php' => ['contratos_asignaciones.create'],
    'contratos-migracion-pm-simulador.php' => ['contratos_asignaciones.create'],
    'exportar-tareas-contractuales.php' => ['contratos_asignaciones.view'],

    // Gestión de Proyectos (PM) — independiente del CRM
    'pm-dashboard.php' => ['pm.view'],
    'pm-proyecto-crear.php' => ['pm.proyectos.create'],
    'pm-proyecto-editar.php' => ['pm.proyectos.edit'],
    'pm-proyecto-ver.php' => ['pm.view'],
    'pm-proyecto-eliminar.php' => ['pm.proyectos.delete'],
    'pm-tablero.php' => ['pm.view'],
    'pm-mis-tareas.php' => ['pm.view'],
    'pm-tarea-editar.php' => ['pm.view'],
    'pm-tarea-eliminar.php' => ['pm.view'],
    'pm-api-tarea-estado.php' => ['pm.view'],
    
    // Usuarios (Admin)
    'admin-rbac-dashboard.php' => ['usuarios.manage'],
    'admin-actividades-dashboard.php' => ['actividades.view'],
    'admin-actividades-editar.php' => ['actividades.edit'],
    
    // Servicios
    
    // Catálogos
    'categorias-dashboard.php' => ['categorias.manage'],
    'entes-dashboard.php' => ['entes.manage'],
    'rubros-dashboard.php' => ['rubros.manage'],
    
    // Perfil
    'profile-dashboard.php' => ['perfil.view'],
    'eliminar-actividad.php' => ['actividades.delete'],
    'get_actividad_detalle.php' => ['actividades.edit'],
    'usuario-dashboard.php' => ['perfil.view'],
    
    // Registros
    'registros-dashboard.php' => ['registros.view'],
    'reporte-clientes.php' => ['registros.view']
];

// Configuración de acciones y sus permisos requeridos
$ACTION_PERMISSIONS = [
    // Clientes
    'clientes_insertar' => ['clientes.create'],
    'clientes_actualizar' => ['clientes.edit'],
    'clientes_eliminar' => ['clientes.delete'],
    
    // Oportunidades
    'oportunidades_insertar' => ['oportunidades.create'],
    'oportunidades_actualizar' => ['oportunidades.edit'],
    'oportunidades_eliminar' => ['oportunidades.delete'],
    
    // Conversiones
    'conversiones_insertar' => ['conversiones.create'],
    'conversiones_actualizar' => ['conversiones.edit'],
    'conversiones_eliminar' => ['conversiones.delete'],
    
    // Contactos
    'contactos_insertar' => ['contactos.create'],
    'contactos_actualizar' => ['contactos.edit'],
    'contactos_eliminar' => ['contactos.delete'],
    
    // Contratos
    'contratos_insertar' => ['contratos.create'],
    'contratos_actualizar' => ['contratos.edit'],
    'contratos_eliminar' => ['contratos.delete'],
    
    // Actividades
    'actividades_insertar' => ['actividades.create'],
    'actividades_actualizar' => ['actividades.edit'],
    'actividades_eliminar' => ['actividades.delete'],
    
    // Asignación por contrato
    'contratos_asignaciones_insertar' => ['contratos_asignaciones.create'],
    'contratos_asignaciones_actualizar' => ['contratos_asignaciones.edit'],
    'contratos_asignaciones_eliminar' => ['contratos_asignaciones.delete'],
    
    // Prospectos
    'prospectos_insertar' => ['prospectos.create'],
    'prospectos_actualizar' => ['prospectos.edit'],
    'prospectos_eliminar' => ['prospectos.delete'],

    // Catálogo de servicios (AJAX compartido por prospectos, oportunidades y contratos)
    'get_categorias_disponibles' => [
        'prospectos.view', 'prospectos.create', 'prospectos.edit',
        'oportunidades.view', 'oportunidades.create', 'oportunidades.edit',
        'contratos.view', 'contratos.create', 'contratos.edit',
        'servicios.view', 'servicios.catalogo', 'clientes.create', 'clientes.edit',
    ],
    'get_servicios_por_categoria' => [
        'prospectos.view', 'prospectos.create', 'prospectos.edit',
        'oportunidades.view', 'oportunidades.create', 'oportunidades.edit',
        'contratos.view', 'contratos.create', 'contratos.edit',
        'servicios.view', 'servicios.catalogo', 'clientes.create', 'clientes.edit',
    ],
    'get_servicios_prospecto' => [
        'prospectos.view', 'prospectos.create', 'prospectos.edit',
        'oportunidades.view', 'oportunidades.create', 'oportunidades.edit',
    ],
    'get_prospecto_detalle' => ['prospectos.view', 'oportunidades.view'],
    
    // Seguimiento
    'seguimiento_insertar' => ['seguimiento.create'],
    'seguimiento_actualizar' => ['seguimiento.edit'],
    'seguimiento_eliminar' => ['seguimiento.delete'],
    
    // Usuarios
    'usuarios_insertar' => ['usuarios.create'],
    'usuarios_actualizar' => ['usuarios.edit'],
    'usuarios_eliminar' => ['usuarios.delete']
];

// Configuración de menús por rol
$MENU_CONFIG = [
    'admin' => [
        'dashboard' => ['icon' => 'fas fa-tachometer-alt', 'text' => 'Dashboard'],
        'crm' => [
            'icon' => 'fas fa-database',
            'text' => 'CRM',
            'items' => [
                'clientes' => ['icon' => 'fas fa-users', 'text' => 'Clientes'],
                'oportunidades' => ['icon' => 'fas fa-bullseye', 'text' => 'Oportunidades'],
                'contratos' => ['icon' => 'fas fa-file-contract', 'text' => 'Contratos']
            ]
        ],
        'administracion' => [
            'icon' => 'fas fa-folder',
            'text' => 'Administración',
            'items' => [
                'usuarios' => ['icon' => 'fas fa-users-cog', 'text' => '+ Usuarios'],
                'servicios' => ['icon' => 'fas fa-cogs', 'text' => '+ Servicios'],
                'categorias' => ['icon' => 'fas fa-tags', 'text' => '+ Categorías'],
                'entes' => ['icon' => 'fas fa-university', 'text' => '+ Entes'],
                'rubros' => ['icon' => 'fas fa-industry', 'text' => '+ Rubros']
            ]
        ],
        'actividades' => ['icon' => 'fas fa-tasks', 'text' => 'Actividades'],
        'perfil' => ['icon' => 'fas fa-user', 'text' => 'Mi Perfil']
    ],
    'agente' => [
        'dashboard' => ['icon' => 'fas fa-tachometer-alt', 'text' => 'Dashboard'],
        'crm' => [
            'icon' => 'fas fa-database',
            'text' => 'CRM',
            'items' => [
                'clientes' => ['icon' => 'fas fa-users', 'text' => 'Clientes'],
                'oportunidades' => ['icon' => 'fas fa-bullseye', 'text' => 'Oportunidades'],
                'contratos' => ['icon' => 'fas fa-file-contract', 'text' => 'Contratos']
            ]
        ],
        'actividades' => ['icon' => 'fas fa-tasks', 'text' => 'Actividades'],
        'perfil' => ['icon' => 'fas fa-user', 'text' => 'Mi Perfil']
    ],
    'usuario' => [
        'dashboard' => ['icon' => 'fas fa-tachometer-alt', 'text' => 'Dashboard'],
        'actividades' => ['icon' => 'fas fa-tasks', 'text' => 'Actividades'],
        'perfil' => ['icon' => 'fas fa-user', 'text' => 'Mi Perfil']
    ]
];

// Configuración de mensajes de error
$ERROR_MESSAGES = [
    'unauthorized' => 'No tienes permisos para acceder a esta funcionalidad.',
    'session_expired' => 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.',
    'invalid_permission' => 'Permiso inválido o no encontrado.',
    'database_error' => 'Error en la base de datos. Contacta al administrador.',
    'cache_error' => 'Error en el sistema de cache.',
    'role_not_found' => 'Rol de usuario no encontrado.'
];

// Configuración de logging
$LOG_CONFIG = [
    'enabled' => RBAC_LOG_ENABLED,
    'level' => RBAC_LOG_LEVEL,
    'file' => 'logs/rbac.log',
    'max_size' => 10485760, // 10MB
    'max_files' => 5
];

// Función para obtener permisos por defecto de un rol
function getDefaultPermissions($role) {
    global $DEFAULT_PERMISSIONS;
    return isset($DEFAULT_PERMISSIONS[$role]) ? $DEFAULT_PERMISSIONS[$role] : [];
}

// Función para verificar permisos de una página
function getPagePermissions($page) {
    global $PAGE_PERMISSIONS;
    return isset($PAGE_PERMISSIONS[$page]) ? $PAGE_PERMISSIONS[$page] : [];
}

// Función para verificar permisos de una acción
function getActionPermissions($action) {
    global $ACTION_PERMISSIONS;
    return isset($ACTION_PERMISSIONS[$action]) ? $ACTION_PERMISSIONS[$action] : [];
}

/** Permisos para endpoints AJAX de categorías/servicios (prospectos, oportunidades, contratos). */
function getCatalogoServiciosPermissions() {
    return getActionPermissions('get_categorias_disponibles');
}

// Función para obtener configuración de menú
function getMenuConfig($role) {
    global $MENU_CONFIG;
    return isset($MENU_CONFIG[$role]) ? $MENU_CONFIG[$role] : [];
}

// Función para obtener mensaje de error
function getErrorMessage($key) {
    global $ERROR_MESSAGES;
    return isset($ERROR_MESSAGES[$key]) ? $ERROR_MESSAGES[$key] : 'Error desconocido.';
}

// Función para logging
function logRBAC($level, $message, $context = []) {
    global $LOG_CONFIG;
    
    if (!$LOG_CONFIG['enabled']) {
        return;
    }
    
    $levels = ['DEBUG' => 0, 'INFO' => 1, 'WARNING' => 2, 'ERROR' => 3];
    $current_level = $levels[$LOG_CONFIG['level']] ?? 1;
    $message_level = $levels[$level] ?? 1;
    
    if ($message_level >= $current_level) {
        $log_entry = date('Y-m-d H:i:s') . " [$level] $message";
        if (!empty($context)) {
            $log_entry .= " " . json_encode($context);
        }
        $log_entry .= PHP_EOL;
        
        $log_file = $LOG_CONFIG['file'];
        $log_dir = dirname($log_file);
        
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
    }
}
