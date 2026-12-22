<?php
/**
 * Sidebar Dinámico basado en permisos RBAC
 * Este componente genera automáticamente el sidebar según los permisos del usuario
 */

// Verificar que $auth esté disponible
if (!isset($auth)) {
    throw new Exception('AuthMiddleware no está inicializado. Incluye este archivo después de inicializar $auth.');
}

if (!function_exists('modulo_pm_sidebar_activo')) {
    require_once dirname(__DIR__, 3) . '/includes/modulos_opcionales.php';
}

// Obtener información del usuario
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$user_id = $auth->getUserId();

require_once dirname(__DIR__, 3) . '/app/Navigation/SidebarNavigation.php';
require_once dirname(__DIR__, 3) . '/app/Wiki/WikiRoutes.php';
require_once dirname(__DIR__, 3) . '/app/Contactos/ContactoRoutes.php';
require_once dirname(__DIR__, 3) . '/app/Cotizador/CotizadorRoutes.php';
require_once dirname(__DIR__, 3) . '/app/Sasyf/SasyfRoutes.php';

if (!function_exists('hasModulePermission')) {
    function hasModulePermission($auth, $module) {
        return SidebarNavigation::hasModulePermission($auth, (string)$module);
    }
}
if (!function_exists('hasPagePermission')) {
    function hasPagePermission($auth, $page) {
        return SidebarNavigation::hasPagePermission($auth, (string)$page);
    }
}
// Ruta pública actual resuelta por el front controller.
$current_route = defined('CRM_ROUTE') ? CRM_ROUTE : '';
$appVersion = defined('APP_VERSION') ? APP_VERSION : '1.0';
$releaseNotes = require dirname(__DIR__, 3) . '/includes/release_notes.php';
$currentRelease = $releaseNotes[$appVersion] ?? null;
?>

<link href="assets/css/sidebar.css?v=<?= (int) (@filemtime(dirname(__DIR__, 3) . '/assets/css/sidebar.css') ?: 1) ?>" rel="stylesheet">

<!-- Sidebar Dinámico con estructura completa -->
<ul class="navbar-nav sidebar sidebar-dark accordion sidebar-dynamic sidebar-role-<?= htmlspecialchars($user_role, ENT_QUOTES, 'UTF-8') ?>" style="background: linear-gradient(180deg, #252951 10%, #1e2342 100%) !important;" id="accordionSidebar">
    
    <!-- Sidebar Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= SidebarNavigation::dashboardForRole($user_role) ?>" style="background: #252951 !important;">
        <div class="sidebar-brand-icon rotate-n-15">
            <span>CRM PSA</span>
        </div>
        <div class="sidebar-brand-text mx-2">Russell Bedford</div>
    </a>
    
    <hr class="sidebar-divider my-0">

    <?php if ($user_role === 'admin'): ?>
    <div class="sidebar-group-heading sidebar-group-operaciones">Operaciones</div>
    <div class="sidebar-group-heading sidebar-group-comercial">Comercial</div>
    <div class="sidebar-group-heading sidebar-group-sistema">Sistema</div>
    <div class="sidebar-group-heading sidebar-group-integraciones">Integraciones</div>
    <?php endif; ?>
    
    <!-- Dashboard Principal según Rol -->
    <?php if ($user_role === 'admin' && hasPagePermission($auth, 'inicio')): ?>
    <li class="nav-item sidebar-section-dashboard <?= $current_route === 'inicio' ? 'active' : '' ?>">
        <a class="nav-link" href="<?=SidebarNavigation::dashboardForRole($user_role)?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Panel principal</span>
        </a>
    </li>
    <?php endif; ?>
    
    <?php if ($user_role === 'agente' && hasPagePermission($auth, 'dashboard-actividades')): ?>
    <li class="nav-item <?= $current_route === 'dashboard-actividades' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= ActividadRoutes::dashboardAgente() ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <?php endif; ?>
    
    <?php if ($user_role === 'usuario' && hasPagePermission($auth, 'mi-dashboard')): ?>
    <li class="nav-item <?= $current_route === 'mi-dashboard' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= ActividadRoutes::dashboardUsuario() ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <?php endif; ?>

    <hr class="sidebar-divider">
    
    <?php require __DIR__.'/_admin.php'; ?>

    <?php require __DIR__.'/_agente.php'; ?>

    <?php require __DIR__.'/_usuario.php'; ?>

    <?php if (modulo_pm_disponible() && $auth->hasPermission('pm.view')): ?>
    <hr class="sidebar-divider">
    <li class="nav-item sidebar-section-proyectos <?= modulo_pm_sidebar_activo($current_route) ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePM" aria-expanded="false" aria-controls="collapsePM">
            <i class="fas fa-fw fa-project-diagram"></i>
            <span>Proyectos</span>
        </a>
        <div id="collapsePM" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item <?= $current_route === 'proyectos' ? 'active' : '' ?>" href="<?=ProyectoRoutes::index()?>">
                    <i class="fas fa-fw fa-folder-open"></i> Todos los proyectos
                </a>
                <a class="collapse-item <?= $current_route === 'proyectos/mis-tareas' ? 'active' : '' ?>" href="<?=ProyectoRoutes::misTareas()?>">
                    <i class="fas fa-fw fa-tasks"></i> Mis tareas
                </a>
                <?php if ($auth->hasPermission('pm.proyectos.create')): ?>
                <a class="collapse-item <?= $current_route === 'proyectos/nuevo' ? 'active' : '' ?>" href="<?=ProyectoRoutes::crear()?>">
                    <i class="fas fa-fw fa-plus"></i> Nuevo proyecto
                </a>
                <?php endif; ?>
            </div>
        </div>
    </li>
    <?php endif; ?>

    <?php if ($user_role !== 'admin' && $auth->hasPermission('contactos.view')): ?>
    <hr class="sidebar-divider">
    <li class="nav-item sidebar-section-contactos <?= str_starts_with($current_route, 'contactos') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= ContactoRoutes::dashboard() ?>">
            <i class="fas fa-fw fa-address-book"></i>
            <span>Contactos</span>
        </a>
    </li>
    <?php endif; ?>
    
    <hr class="sidebar-divider">

    <?php if ($user_role !== 'admin'): ?>
    <li class="nav-item sidebar-section-wiki <?= str_starts_with($current_route, 'wiki') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= WikiRoutes::index() ?>">
            <i class="fas fa-fw fa-play-circle"></i>
            <span>Tutoriales</span>
        </a>
    </li>
    <hr class="sidebar-divider">
    <?php endif; ?>
    
    <!-- Portal Virtual -->
    <li class="nav-item sidebar-section-portal">
        <a class="nav-link" href="https://crm.example.invalid" target="_blank" rel="noopener noreferrer">
            <i class="fas fa-fw fa-globe"></i>
            <span>Portal Virtual</span>
        </a>
    </li>

    <?php if ($user_role === 'admin'): ?>
    <hr class="sidebar-divider">
    <li class="nav-item sidebar-section-wiki <?= str_starts_with($current_route, 'wiki') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= WikiRoutes::index() ?>">
            <i class="fas fa-fw fa-play-circle"></i>
            <span>Tutoriales</span>
        </a>
    </li>
    <?php if (defined('SASYF_ON_REQUEST_MODE') && SASYF_ON_REQUEST_MODE): ?>
    <li class="nav-item sidebar-section-sasyf">
        <button type="button" class="nav-link sidebar-static-integration" data-integration="sasyf" aria-controls="integrationInfoModal" aria-haspopup="dialog">
            <i class="fas fa-fw fa-link"></i>
            <span>SASYF <small class="sidebar-request-badge ml-1">A pedido</small></span>
        </button>
    </li>
    <?php elseif (defined('SASYF_ENABLED') && SASYF_ENABLED): ?>
    <li class="nav-item sidebar-section-sasyf <?= $current_route === 'integraciones/sasyf' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= SasyfRoutes::dashboard() ?>">
            <i class="fas fa-fw fa-link"></i>
            <span>SASYF<?php if (defined('SASYF_EVALUATION_MODE') && SASYF_EVALUATION_MODE): ?> <small class="sidebar-evaluation-badge ml-1">En evaluación</small><?php endif; ?></span>
        </a>
    </li>
    <?php endif; ?>
    <li class="nav-item sidebar-section-starsoft">
        <button type="button" class="nav-link sidebar-static-integration" data-integration="starsoft" aria-controls="integrationInfoModal" aria-haspopup="dialog">
            <i class="fas fa-fw fa-plug"></i>
            <span>Starsoft <small class="sidebar-request-badge ml-1">A pedido</small></span>
        </button>
    </li>
    <li class="nav-item sidebar-section-marketing">
        <button type="button" class="nav-link sidebar-static-integration" data-integration="marketing" aria-controls="integrationInfoModal" aria-haspopup="dialog">
            <i class="fas fa-fw fa-bullhorn"></i>
            <span>Marketing <small class="sidebar-request-badge ml-1">A pedido</small></span>
        </button>
    </li>
    <li class="nav-item sidebar-section-automatizacion">
        <button type="button" class="nav-link sidebar-static-integration" data-integration="automatizacion" aria-controls="integrationInfoModal" aria-haspopup="dialog">
            <i class="fas fa-fw fa-robot"></i>
            <span>Automatización <small class="sidebar-request-badge ml-1">A pedido</small></span>
        </button>
    </li>
    <li class="nav-item sidebar-section-slack">
        <button type="button" class="nav-link sidebar-static-integration" data-integration="slack" aria-controls="integrationInfoModal" aria-haspopup="dialog">
            <i class="fab fa-fw fa-slack"></i>
            <span>Slack <small class="sidebar-request-badge ml-1">A pedido</small></span>
        </button>
    </li>
    <?php endif; ?>
    
    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline sidebar-footer">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

    <!-- Versión del sistema -->
    <li class="nav-item text-center py-2 sidebar-footer" style="margin-top: auto;">
        <?php if ($currentRelease): ?>
        <button type="button" class="btn btn-link p-0 version-release-trigger" data-toggle="modal" data-target="#versionReleaseModal" aria-label="Ver novedades de la versión <?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>">
            v<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?>
        </button>
        <?php else: ?>
        <span class="version-release-trigger">v<?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?></span>
        <?php endif; ?>
    </li>
</ul>

<?php if ($currentRelease): ?>
<div class="modal fade" id="versionReleaseModal" tabindex="-1" role="dialog" aria-labelledby="versionReleaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title" id="versionReleaseModalLabel"><i class="fas fa-rocket mr-2" aria-hidden="true"></i>Novedades de la versión <?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?></h5>
                    <?php if (!empty($currentRelease['fecha'])): ?>
                    <small class="text-white-50">Actualización del <?= htmlspecialchars($currentRelease['fecha'], ENT_QUOTES, 'UTF-8') ?></small>
                    <?php endif; ?>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <h6 class="font-weight-bold text-primary"><i class="fas fa-plus-circle mr-1" aria-hidden="true"></i>Se agregó</h6>
                <ul class="mb-4">
                    <?php foreach (($currentRelease['agregado'] ?? []) as $item): ?>
                    <li class="mb-2"><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>

                <h6 class="font-weight-bold text-success"><i class="fas fa-check-circle mr-1" aria-hidden="true"></i>Mejoras</h6>
                <ul class="mb-0">
                    <?php foreach (($currentRelease['mejorado'] ?? []) as $item): ?>
                    <li class="mb-2"><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($user_role === 'admin'): ?>
<div class="integration-info-overlay" id="integrationInfoModal" hidden>
    <div class="integration-info-dialog">
        <div class="modal-content integration-info-modal" role="dialog" aria-modal="true" aria-labelledby="integrationInfoTitle" aria-describedby="integrationInfoSummary">
            <div class="modal-header">
                <div>
                    <div class="integration-info-kicker">Integración a pedido</div>
                    <h5 class="modal-title" id="integrationInfoTitle"><i id="integrationInfoIcon" class="fas fa-plug mr-2" aria-hidden="true"></i><span id="integrationInfoTitleText">Integración</span></h5>
                </div>
                <button type="button" class="close" data-integration-modal-close aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <p id="integrationInfoSummary" class="integration-info-summary"></p>
                <h6 class="font-weight-bold text-primary mb-3">Posibilidades a evaluar</h6>
                <ul id="integrationInfoOptions" class="integration-info-options"></ul>
                <div class="alert alert-light border mb-0 small">
                    <i class="fas fa-info-circle text-info mr-1" aria-hidden="true"></i>
                    El alcance final depende de los accesos disponibles, las APIs o conectores, los permisos y las licencias del sistema involucrado.
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-integration-modal-close>Cerrar</button></div>
        </div>
    </div>
</div>
<?php endif; ?>
