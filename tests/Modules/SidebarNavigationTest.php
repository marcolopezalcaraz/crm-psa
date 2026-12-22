<?php

$root = dirname(__DIR__, 2);
require_once $root.'/app/Navigation/SidebarNavigation.php';
defined('APP_VERSION') || define('APP_VERSION', '1.4.1');

final class SidebarNavigationAuthStub
{
    public function __construct(private string $role, private array $permissions = []) {}
    public function getUserName(): string { return 'Prueba'; }
    public function getUserRole(): string { return $this->role; }
    public function getUserId(): int { return 1; }
    public function hasPermission(string $permission): bool { return in_array($permission, $this->permissions, true); }
    public function hasAnyPermission(array $permissions): bool { return (bool)array_intersect($permissions, $this->permissions); }
}

assert(SidebarNavigation::dashboardForRole('admin') === '/inicio');
assert(SidebarNavigation::dashboardForRole('agente') === '/dashboard-actividades');
assert(SidebarNavigation::dashboardForRole('usuario') === '/mi-dashboard');

$admin = new SidebarNavigationAuthStub('admin', ['clientes.view', 'usuarios.manage']);
assert(SidebarNavigation::hasModulePermission($admin, 'crm'));
assert(SidebarNavigation::hasModulePermission($admin, 'administracion'));
assert(!SidebarNavigation::hasModulePermission($admin, 'pm'));
assert(SidebarNavigation::hasPagePermission($admin, 'clientes'));
assert(!SidebarNavigation::hasPagePermission($admin, 'administracion/categorias'));
assert(SidebarNavigation::hasPagePermission($admin, 'pagina-sin-regla'));

$component = file_get_contents($root.'/components/sidebar-dynamic.php');
assert($component !== false && substr_count($component, 'require ') === 1, 'El componente debe ser una entrada pequeña');
assert(is_file($root.'/assets/css/sidebar.css'), 'Falta el CSS externo del sidebar');
$adminSidebar = file_get_contents($root.'/views/navigation/sidebar/_admin.php');
assert($adminSidebar !== false, 'Falta la vista administrativa del sidebar');
assert(substr_count($adminSidebar, 'ContratoRoutes::asignaciones()') === 1, 'Asignación por Contrato debe aparecer únicamente dentro de CRM');
$actividadesFlag = substr($adminSidebar, strpos($adminSidebar, '$actividades_menu_abierto'), 500);
assert(!str_contains($actividadesFlag, 'contratos/asignaciones'), 'Asignación por Contrato no debe abrir Control de Actividades');
assert(!preg_match('/class="collapse<\?=\s*\$[a-z_]+\s*\?\s*\' show\'/i', $adminSidebar), 'Las rutas activas no deben dejar paneles flotantes abiertos después de navegar');
assert(substr_count($adminSidebar, 'aria-expanded="false"') >= 4, 'Los grupos administrativos deben iniciar visualmente cerrados');
foreach (['admin', 'agente', 'usuario'] as $role) {
    assert(is_file($root.'/views/navigation/sidebar/_'.$role.'.php'), "Falta la vista del rol {$role}");
}

defined('CRM_ROUTE') || define('CRM_ROUTE', 'mi-dashboard');
$render = static function (SidebarNavigationAuthStub $auth) use ($root): string {
    ob_start();
    require $root.'/components/sidebar-dynamic.php';
    return (string)ob_get_clean();
};
$userHtml = $render(new SidebarNavigationAuthStub('usuario', [
    'dashboard.usuario', 'perfil.view', 'contratos_asignaciones.view', 'pm.view', 'contactos.view',
]));
foreach (['Dashboard', 'Mi Perfil', 'Asignación por Contrato', 'Proyectos', 'Contactos', 'Tutoriales', 'Portal Virtual'] as $label) {
    assert(strpos($userHtml, $label) !== false, "Falta {$label} en el sidebar del usuario");
}
assert(strpos($userHtml, 'sidebar-role-usuario') !== false);
assert(strpos($userHtml, 'v1.4.1') !== false, 'El sidebar debe mostrar la versión actual en formato compacto');
assert(strpos($userHtml, 'fa-info-circle') === false, 'La versión no debe mostrar un icono informativo permanente');
assert(strpos($userHtml, 'data-target="#versionReleaseModal"') !== false, 'La versión debe abrir el modal de novedades');
assert(strpos($userHtml, 'Se agregó') !== false && strpos($userHtml, 'Mejoras') !== false, 'El modal debe separar agregados y mejoras');
$proyectosUsuarioPos = strpos($userHtml, '>Proyectos<');
$contactosUsuarioPos = strpos($userHtml, '>Contactos<');
assert($proyectosUsuarioPos !== false && $contactosUsuarioPos > $proyectosUsuarioPos, 'Contactos debe aparecer debajo de Proyectos para el usuario');
$sidebarCss = file_get_contents($root.'/assets/css/sidebar.css');
assert(str_contains($sidebarCss, '.sidebar-dynamic:not(.toggled) > .nav-item > .collapse {') && str_contains($sidebarCss, 'left: calc(100% + 0.45rem)'), 'El submenú expandido debe mostrarse como panel flotante junto al sidebar');
assert(str_contains($sidebarCss, '.sidebar-role-usuario > .sidebar-section-proyectos { order: 30; }'));
assert(str_contains($sidebarCss, '.sidebar-role-usuario > .sidebar-section-contactos { order: 40; }'));
assert(str_contains($sidebarCss, '.sidebar-role-usuario > .sidebar-section-wiki { order: 50; }'));
assert(!str_contains($sidebarCss, '@keyframes rb-version-colors'), 'La versión ya no debe cambiar de color');
assert(str_contains($sidebarCss, 'color: rgba(207, 215, 234, 0.48) !important'), 'La versión debe utilizar un gris apagado');

$agentHtml = $render(new SidebarNavigationAuthStub('agente', [
    'dashboard.agente', 'pm.view', 'contactos.view',
]));
assert(strpos($agentHtml, '>Contactos<') !== false, 'El agente debe ver Contactos en el sidebar');

$adminHtml = $render(new SidebarNavigationAuthStub('admin', [
    'clientes.view', 'prospectos.view', 'oportunidades.view', 'contratos.view',
]));
$prospectosPos = strpos($adminHtml, 'Prospectos');
$oportunidadesPos = strpos($adminHtml, 'Oportunidades');
$clientesPos = strpos($adminHtml, '> Clientes');
$contratosPos = strpos($adminHtml, '> Contratos');
assert($prospectosPos < $oportunidadesPos && $oportunidadesPos < $clientesPos && $clientesPos < $contratosPos, 'El flujo CRM debe ordenar Prospectos, Oportunidades, Clientes y Contratos');

echo "SidebarNavigationTest OK\n";
