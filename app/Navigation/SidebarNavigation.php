<?php
require_once __DIR__.'/../Prospectos/ProspectoRoutes.php';
require_once __DIR__.'/../Oportunidades/OportunidadRoutes.php';
require_once __DIR__.'/../Clientes/ClienteRoutes.php';
require_once __DIR__.'/../Contratos/ContratoRoutes.php';
require_once __DIR__.'/../Contratos/ContratoEconomicoRoutes.php';
require_once __DIR__.'/../Conversiones/ConversionRoutes.php';
require_once __DIR__.'/../Contactos/ContactoRoutes.php';
require_once __DIR__.'/../Seguimientos/SeguimientoRoutes.php';
require_once __DIR__.'/../Usuarios/UsuarioRoutes.php';
require_once __DIR__.'/../Catalogos/CatalogoRoutes.php';
require_once __DIR__.'/../Actividades/ActividadRoutes.php';
require_once __DIR__.'/../Proyectos/ProyectoRoutes.php';
require_once __DIR__.'/../Auth/AuthRoutes.php';

final class SidebarNavigation
{
    private const MODULE_PERMISSIONS = [
        'crm' => ['clientes.view', 'prospectos.view', 'oportunidades.view', 'contratos.view', 'contactos.view'],
        'actividades' => ['actividades.view', 'actividades.edit'],
        'contratos_asignaciones' => ['contratos_asignaciones.view'],
        'pm' => ['pm.view'],
        'administracion' => ['usuarios.manage', 'servicios.catalogo', 'categorias.manage'],
        'perfil' => ['perfil.view', 'perfil.edit'],
    ];

    private const PAGE_PERMISSIONS = [
        'inicio' => ['dashboard.admin'],
        'dashboard-actividades' => ['dashboard.agente'],
        'mi-dashboard' => ['dashboard.usuario'],
        'clientes' => ['clientes.view'],
        'oportunidades' => ['oportunidades.view'],
        'oportunidades/propuestas' => ['oportunidades.view'],
        'contratos' => ['contratos.view'],
        'usuarios' => ['usuarios.manage'],
        'catalogos/servicios' => ['servicios.catalogo'],
        'administracion/categorias' => ['categorias.manage'],
        'perfil' => ['perfil.view'],
        'perfil/admin' => ['perfil.view'],
        'prospectos' => ['prospectos.view'],
        'conversiones' => ['conversiones.view'],
        'contactos' => ['contactos.view'],
        'seguimientos' => ['seguimiento.view'],
        'administracion/entes' => ['entes.manage'],
        'administracion/rubros' => ['rubros.manage'],
        'actividades/detallado/admin' => ['detallado.view'],
        'actividades/registros/admin' => ['registros.view'],
        'actividades/crm' => ['actividades.view'],
        'actividades/detallado' => ['detallado.view'],
        'actividades/registros' => ['registros.view'],
        'catalogos/actividades' => ['actividades.catalogo'],
        'administracion/clientes' => ['clientes.catalogo'],
        'contratos/asignaciones' => ['contratos_asignaciones.view'],
        'contratos/asignaciones/nueva' => ['contratos_asignaciones.create'],
        'contratos/asignaciones/editar' => ['contratos_asignaciones.edit'],
        'contratos/asignaciones/ver' => ['contratos_asignaciones.view'],
        'contratos/asignaciones/participante' => ['contratos_asignaciones.view'],
        'mis-asignaciones' => ['contratos_asignaciones.view'],
        'administracion/tareas-contractuales' => ['contratos_asignaciones.create'],
        'mis-asignaciones/exportar' => ['contratos_asignaciones.view'],
        'proyectos' => ['pm.view'],
        'proyectos/nuevo' => ['pm.proyectos.create'],
        'proyectos/editar' => ['pm.proyectos.edit'],
        'proyectos/ver' => ['pm.view'],
        'proyectos/tablero' => ['pm.view'],
        'proyectos/mis-tareas' => ['pm.view'],
        'proyectos/tareas/editar' => ['pm.view'],
    ];

    public static function hasModulePermission(object $auth, string $module): bool
    {
        $permissions = self::MODULE_PERMISSIONS[$module] ?? null;
        return $permissions !== null && $auth->hasAnyPermission($permissions);
    }

    public static function hasPagePermission(object $auth, string $page): bool
    {
        $permissions = self::PAGE_PERMISSIONS[$page] ?? null;
        return $permissions === null || $auth->hasAnyPermission($permissions);
    }

    public static function dashboardForRole(string $role): string
    {
        return match ($role) {
            'admin' => '/inicio',
            'agente' => ActividadRoutes::dashboardAgente(),
            default => ActividadRoutes::dashboardUsuario(),
        };
    }
}
