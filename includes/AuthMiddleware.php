<?php
/**
 * AuthMiddleware - Clase para manejar autenticación y autorización
 * Middleware que se ejecuta al inicio de cada página
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/RBACManager.php';
require_once __DIR__ . '/auth_module.php';

class AuthMiddleware {
    private $rbac;
    private $user_id;
    private $user_rol;
    private $user_name;
    private string $user_email = '';
    private bool $user_super_admin = false;
    
    public function __construct() {
        // Iniciar sesión si no está iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $ahora=time();$inactividad=(int)app_env('SESSION_IDLE_TIMEOUT','3600');
        if(!empty($_SESSION['last_activity'])&&$inactividad>0&&$ahora-(int)$_SESSION['last_activity']>$inactividad){$_SESSION=[];session_destroy();$this->redirectToLogin();}
        $_SESSION['last_activity']=$ahora;
        if(empty($_SESSION['last_regeneration'])||$ahora-(int)$_SESSION['last_regeneration']>900){session_regenerate_id(true);$_SESSION['last_regeneration']=$ahora;}
        
        // Verificar si el usuario está logueado
        if (!isset($_SESSION['user_id'])) {
            $this->redirectToLogin();
        }
        
        $this->user_id = (int)$_SESSION['user_id'];
        global $pdo;
        $user=$pdo instanceof PDO?auth_service($pdo)->usuarioActivo($this->user_id):null;
        if(!$user){$_SESSION=[];session_destroy();$this->redirectToLogin();}
        $this->user_rol=(string)$user['rol'];
        $this->user_name=(string)$user['name'];
        $this->user_email=(string)$user['email'];
        $this->user_super_admin=!empty($user['es_super_admin']);
        $_SESSION['user_rol']=$this->user_rol;
        $_SESSION['user_name']=$this->user_name;
        $_SESSION['es_super_admin']=$this->user_super_admin;
        $_SESSION['debe_cambiar_password']=!empty($user['debe_cambiar_password']);

        if (!empty($_SESSION['debe_cambiar_password'])
            && (!defined('CRM_ROUTE') || CRM_ROUTE !== 'cambiar-password')) {
            header('Location: '.AuthRoutes::cambiarPasswordObligatorio());
            exit;
        }
        
        // Inicializar RBAC
        $this->rbac = new RBACManager($pdo, $this->user_id, $this->user_rol);
    }
    
    /**
     * Requerir un permiso específico
     */
    public function requirePermission($permission) {
        $this->rbac->requirePermission($permission);
    }
    
    /**
     * Requerir al menos uno de los permisos especificados
     */
    public function requireAnyPermission($permissions) {
        $this->rbac->requireAnyPermission($permissions);
    }
    
    /**
     * Requerir todos los permisos especificados
     */
    public function requireAllPermissions($permissions) {
        $this->rbac->requireAllPermissions($permissions);
    }
    
    /**
     * Verificar si el usuario tiene un permiso
     */
    public function hasPermission($permission) {
        return $this->rbac->hasPermission($permission);
    }
    
    /**
     * Verificar si el usuario tiene al menos uno de los permisos
     */
    public function hasAnyPermission($permissions) {
        return $this->rbac->hasAnyPermission($permissions);
    }
    
    /**
     * Verificar si el usuario tiene todos los permisos
     */
    public function hasAllPermissions($permissions) {
        return $this->rbac->hasAllPermissions($permissions);
    }
    
    /**
     * Obtener el objeto RBAC
     */
    public function getRBAC() {
        return $this->rbac;
    }
    
    /**
     * Obtener información del usuario
     */
    public function getUserInfo() {
        return [
            'id' => $this->user_id,
            'rol' => $this->user_rol,
            'name' => $this->user_name,
            'email' => $this->user_email,
            'es_super_admin' => $this->user_super_admin,
        ];
    }
    
    /**
     * Verificar si el usuario es administrador
     */
    public function isAdmin() {
        return $this->rbac->isAdmin();
    }

    public function isSuperAdmin(): bool {
        return $this->user_super_admin;
    }
    
    /**
     * Verificar si el usuario es agente
     */
    public function isAgent() {
        return $this->rbac->isAgent();
    }
    
    /**
     * Verificar si el usuario es usuario regular
     */
    public function isUser() {
        return $this->rbac->isUser();
    }
    
    /**
     * Obtener elementos del menú según permisos
     */
    public function getMenuItems() {
        return $this->rbac->getMenuItems();
    }
    
    /**
     * Redirigir a login
     */
    private function redirectToLogin() {
        header('Location: '.AuthRoutes::login());
        exit;
    }
    
    /**
     * Cerrar sesión
     */
    public function logout() {
        session_destroy();
        header('Location: '.AuthRoutes::login());
        exit;
    }
    
    /**
     * Verificar si la sesión ha expirado
     */
    public function checkSessionExpiry() {
        $session_timeout = 3600; // 1 hora
        
        if (isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity']) > $session_timeout) {
            $this->logout();
        }
        
        $_SESSION['last_activity'] = time();
    }
    
    /**
     * Obtener el nombre del usuario
     */
    public function getUserName() {
        return $this->user_name;
    }

    public function getUserEmail(): string {
        return $this->user_email;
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
    
    /**
     * Verificar permisos para una página específica
     */
    public function checkPageAccess($page_name) {
        $page_permissions = [
            'dashboard' => ['dashboard.view'],
            'clientes' => ['clientes.view'],
            'oportunidades' => ['oportunidades.view'],
            'contratos' => ['contratos.view'],
            'actividades' => ['actividades.view'],
            'usuarios' => ['usuarios.manage'],
            'servicios' => ['servicios.view'],
            'perfil' => ['perfil.view']
        ];
        
        if (isset($page_permissions[$page_name])) {
            $this->requireAnyPermission($page_permissions[$page_name]);
        }
    }
    
    /**
     * Obtener permisos del usuario para un módulo específico
     */
    public function getModulePermissions($module) {
        return $this->rbac->getPermissionsByModule($module);
    }
    
    /**
     * Verificar si el usuario puede realizar una acción específica
     */
    public function canPerformAction($module, $action) {
        $permission = $module . '.' . $action;
        return $this->hasPermission($permission);
    }
    
    /**
     * Obtener todos los permisos del usuario
     */
    public function getAllPermissions() {
        return $this->rbac->getPermissions();
    }
    
    /**
     * Limpiar cache de permisos
     */
    public function clearPermissionCache() {
        $this->rbac->clearCache();
    }
}
