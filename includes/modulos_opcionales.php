<?php
/**
 * Módulos opcionales (no desplegados en producción hasta aprobación).
 * Ver docs/modulo_contrato_asignaciones.md y docs/modulo_proyecto.md
 */

function modulo_contratos_asignaciones_disponible(): bool
{
    return is_file(__DIR__ . '/contratos_asignaciones_helper.php');
}

function modulo_pm_disponible(): bool
{
    return is_file(__DIR__ . '/pm_helper.php');
}

function modulo_cargar_contratos_asignaciones(PDO $pdo): void
{
    if (!modulo_contratos_asignaciones_disponible()) {
        return;
    }
    require_once __DIR__ . '/contratos_asignaciones_helper.php';
    contratos_asignaciones_ensure_schema($pdo);
    contratos_asignaciones_ensure_rbac_permissions($pdo);
}

function modulo_cargar_pm(PDO $pdo): void
{
    if (!modulo_pm_disponible()) {
        return;
    }
    require_once __DIR__ . '/pm_helper.php';
    pm_ensure_schema($pdo);
    pm_ensure_rbac_permissions($pdo);
}

function modulo_pm_sidebar_activo(string $currentPage): bool
{
    if (!modulo_pm_disponible()) {
        return false;
    }
    if (!function_exists('pm_sidebar_activo')) {
        require_once __DIR__ . '/pm_helper.php';
    }
    return pm_sidebar_activo($currentPage);
}
