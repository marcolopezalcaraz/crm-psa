<?php
require_once __DIR__.'/../app/Auth/AuthRoutes.php';

/**
 * RBACManager - Clase principal para manejar permisos y roles
 * Sistema de Control de Acceso Basado en Roles (RBAC)
 */

class RBACManager {
    private $pdo;
    private $user_id;
    private $user_rol;
    private $permissions = [];
    private $cache_enabled = true;
    private $cache_duration = 300; // 5 minutos
    
    public function __construct($pdo, $user_id, $user_rol) {
        $this->pdo = $pdo;
        $this->user_id = $user_id;
        $this->user_rol = $user_rol;
        $this->loadPermissions();
    }
    
    /**
     * Cargar permisos del usuario desde la base de datos
     */
    private function loadPermissions() {
        try {
            // Verificar si hay cache disponible
            if ($this->cache_enabled && $this->hasValidCache()) {
                $this->permissions = $this->getCachedPermissions();
                return;
            }
            
            // Cargar permisos desde la base de datos
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT p.name 
                FROM permissions p
                JOIN role_permissions rp ON p.id = rp.permission_id
                JOIN roles r ON rp.role_id = r.id
                WHERE r.name = ?
                ORDER BY p.name
            ");
            $stmt->execute([$this->user_rol]);
            $this->permissions = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Guardar en cache
            if ($this->cache_enabled) {
                $this->cachePermissions();
            }
            
        } catch (PDOException $e) {
            // En caso de error, usar permisos básicos según el rol
            $this->permissions = $this->getFallbackPermissions();
            error_log("Error cargando permisos RBAC: " . $e->getMessage());
        }
    }
    
    /**
     * Verificar si el usuario tiene un permiso específico
     */
    public function hasPermission($permission) {
        if ($this->user_rol === 'admin' || in_array('*', $this->permissions, true)) {
            return true;
        }
        return in_array($permission, $this->permissions);
    }
    
    /**
     * Verificar si el usuario tiene al menos uno de los permisos especificados
     */
    public function hasAnyPermission($permissions) {
        if (!is_array($permissions)) {
            $permissions = [$permissions];
        }
        
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Verificar si el usuario tiene todos los permisos especificados
     */
    public function hasAllPermissions($permissions) {
        if (!is_array($permissions)) {
            $permissions = [$permissions];
        }
        
        foreach ($permissions as $permission) {
            if (!$this->hasPermission($permission)) {
                return false;
            }
        }
        return true;
    }
    
    /**
     * Requerir un permiso específico (redirige si no lo tiene)
     */
    public function requirePermission($permission) {
        if (!$this->hasPermission($permission)) {
            $this->logAccessAttempt($permission, false);
            $this->redirectToUnauthorized();
        }
        $this->logAccessAttempt($permission, true);
    }
    
    /**
     * Requerir al menos uno de los permisos especificados
     */
    public function requireAnyPermission($permissions) {
        if (!$this->hasAnyPermission($permissions)) {
            $this->logAccessAttempt(implode('|', $permissions), false);
            $this->redirectToUnauthorized();
        }
        $this->logAccessAttempt(implode('|', $permissions), true);
    }
    
    /**
     * Requerir todos los permisos especificados
     */
    public function requireAllPermissions($permissions) {
        if (!$this->hasAllPermissions($permissions)) {
            $this->logAccessAttempt(implode('&', $permissions), false);
            $this->redirectToUnauthorized();
        }
        $this->logAccessAttempt(implode('&', $permissions), true);
    }
    
    /**
     * Obtener todos los permisos del usuario
     */
    public function getPermissions() {
        return $this->permissions;
    }
    
    /**
     * Obtener permisos por módulo
     */
    public function getPermissionsByModule($module) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.name, p.description, p.action
                FROM permissions p
                JOIN role_permissions rp ON p.id = rp.permission_id
                JOIN roles r ON rp.role_id = r.id
                WHERE r.name = ? AND p.module = ?
                ORDER BY p.action
            ");
            $stmt->execute([$this->user_rol, $module]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * Obtener elementos del menú según permisos
     */
    public function getMenuItems() {
        $menuItems = [];
        $currentRoute = defined('CRM_ROUTE') ? CRM_ROUTE : '';
        
        // Dashboard
        if ($this->hasPermission('dashboard.view')) {
            $menuItems[] = [
                'url' => '/inicio',
                'icon' => 'fas fa-tachometer-alt',
                'text' => 'Dashboard',
                'active' => $currentRoute === 'inicio'
            ];
        }
        
        // CRM Section
        $crmItems = [];
        if ($this->hasPermission('clientes.view')) {
            $crmItems[] = [
                'url' => '/clientes',
                'icon' => 'fas fa-users',
                'text' => 'Clientes',
                'active' => str_starts_with($currentRoute, 'clientes')
            ];
        }
        
        if ($this->hasPermission('oportunidades.view')) {
            $crmItems[] = [
                'url' => '/oportunidades',
                'icon' => 'fas fa-bullseye',
                'text' => 'Oportunidades',
                'active' => str_starts_with($currentRoute, 'oportunidades')
            ];
        }
        
        if ($this->hasPermission('contratos.view')) {
            $crmItems[] = [
                'url' => '/contratos',
                'icon' => 'fas fa-file-contract',
                'text' => 'Contratos',
                'active' => str_starts_with($currentRoute, 'contratos')
            ];
        }
        
        if (!empty($crmItems)) {
            $menuItems[] = [
                'type' => 'section',
                'title' => 'CRM',
                'icon' => 'fas fa-database',
                'items' => $crmItems
            ];
        }
        
        // Administración Section
        $adminItems = [];
        if ($this->hasPermission('usuarios.manage')) {
            $adminItems[] = [
                'url' => '/usuarios',
                'icon' => 'fas fa-users-cog',
                'text' => '+ Usuarios',
                'active' => $currentRoute === 'usuarios'
            ];
        }
        
        if ($this->hasPermission('servicios.catalogo')) {
            $adminItems[] = [
                'url' => '/catalogos/servicios',
                'icon' => 'fas fa-cogs',
                'text' => '+ Servicios',
                'active' => $currentRoute === 'catalogos/servicios'
            ];
        }
        
        if ($this->hasPermission('categorias.manage')) {
            $adminItems[] = [
                'url' => '/administracion/categorias',
                'icon' => 'fas fa-tags',
                'text' => '+ Categorías',
                'active' => $currentRoute === 'administracion/categorias'
            ];
        }
        
        if ($this->hasPermission('entes.manage')) {
            $adminItems[] = [
                'url' => '/administracion/entes',
                'icon' => 'fas fa-university',
                'text' => '+ Entes',
                'active' => $currentRoute === 'administracion/entes'
            ];
        }
        
        if ($this->hasPermission('rubros.manage')) {
            $adminItems[] = [
                'url' => '/administracion/rubros',
                'icon' => 'fas fa-industry',
                'text' => '+ Rubros',
                'active' => $currentRoute === 'administracion/rubros'
            ];
        }
        
        if (!empty($adminItems)) {
            $menuItems[] = [
                'type' => 'section',
                'title' => 'Administración',
                'icon' => 'fas fa-folder',
                'items' => $adminItems
            ];
        }
        
        // Actividades
        if ($this->hasPermission('actividades.view')) {
            $menuItems[] = [
                'url' => '/actividades',
                'icon' => 'fas fa-tasks',
                'text' => 'Actividades',
                'active' => str_starts_with($currentRoute, 'actividades')
            ];
        }
        
        // Perfil
        if ($this->hasPermission('perfil.view')) {
            $menuItems[] = [
                'url' => '/perfil',
                'icon' => 'fas fa-user',
                'text' => 'Mi Perfil',
                'active' => str_starts_with($currentRoute, 'perfil')
            ];
        }
        
        return $menuItems;
    }
    
    /**
     * Log de intentos de acceso
     */
    private function logAccessAttempt($permission, $granted) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO access_logs (user_id, page, action, ip_address, user_agent, success, error_message)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $this->user_id,
                defined('CRM_ROUTE') ? CRM_ROUTE : 'unknown',
                $permission,
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                $granted ? 1 : 0,
                $granted ? null : 'Acceso denegado para el rol '.$this->user_rol
            ]);
        } catch (PDOException $e) {
            // Silenciar errores de logging para no afectar la funcionalidad principal
            error_log("Error logging access attempt: " . $e->getMessage());
        }
    }
    
    /**
     * Redirigir a página de acceso no autorizado
     */
    private function redirectToUnauthorized() {
        header('Location: '.AuthRoutes::accesoDenegado());
        exit;
    }
    
    /**
     * Permisos de fallback en caso de error de BD
     */
    private function getFallbackPermissions() {
        switch ($this->user_rol) {
            case 'admin':
                return ['*']; // Todos los permisos
            case 'agente':
                return [
                    'dashboard.view',
                    'clientes.view', 'clientes.create', 'clientes.edit',
                    'oportunidades.view', 'oportunidades.create', 'oportunidades.edit',
                    'contratos.view', 'contratos.create', 'contratos.edit',
                    'actividades.view', 'actividades.create', 'actividades.edit',
                    'contratos_asignaciones.view', 'contratos_asignaciones.create',
                    'contratos_asignaciones.edit', 'contratos_asignaciones.delete',
                    'perfil.view', 'perfil.edit'
                ];
            case 'usuario':
                return [
                    'dashboard.view',
                    'actividades.view',
                    'contratos_asignaciones.view',
                    'perfil.view', 'perfil.edit'
                ];
            default:
                return [];
        }
    }
    
    /**
     * Cache de permisos (implementación básica)
     */
    private function hasValidCache() {
        // Implementación básica - siempre retorna false
        // En producción se puede implementar con Redis o Memcached
        return false;
    }
    
    private function getCachedPermissions() {
        return [];
    }
    
    private function cachePermissions() {
        // Implementación básica - no hace nada
        // En producción se puede implementar con Redis o Memcached
    }
    
    /**
     * Limpiar cache de permisos
     */
    public function clearCache() {
        $this->permissions = [];
        $this->loadPermissions();
    }
    
    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin() {
        return $this->user_rol === 'admin';
    }
    
    /**
     * Verificar si el usuario es agente
     */
    public function isAgent() {
        return $this->user_rol === 'agente';
    }
    
    /**
     * Verificar si el usuario es usuario regular
     */
    public function isUser() {
        return $this->user_rol === 'usuario';
    }
    
    /**
     * Obtener el rol del usuario
     */
    public function getUserRole() {
        return $this->user_rol;
    }
    
    /**
     * Obtener el ID del usuario
     */
    public function getUserId() {
        return $this->user_id;
    }
}
