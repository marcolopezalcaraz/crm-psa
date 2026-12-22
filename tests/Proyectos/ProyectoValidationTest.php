<?php

require_once dirname(__DIR__, 2).'/app/Proyectos/ProyectoSupport.php';
require_once dirname(__DIR__, 2).'/includes/rbac_config.php';

function proyectoValidationAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

proyectoValidationAssert(pm_validar_periodo(null, null) === null, 'Las fechas opcionales deben aceptarse.');
proyectoValidationAssert(pm_validar_periodo('2026-08-01', '2026-08-31') === null, 'El período válido fue rechazado.');
proyectoValidationAssert(pm_validar_periodo('2026-08-31', '2026-08-01') !== null, 'Se aceptó un período invertido.');
proyectoValidationAssert(pm_validar_periodo('2026-02-30', null) !== null, 'Se aceptó una fecha inexistente.');

foreach (['admin', 'agente', 'usuario'] as $role) {
    proyectoValidationAssert(in_array('pm.view', $DEFAULT_PERMISSIONS[$role] ?? [], true), "{$role} perdió acceso al módulo.");
    proyectoValidationAssert(in_array('pm.tareas.manage', $DEFAULT_PERMISSIONS[$role] ?? [], true), "{$role} perdió gestión de tareas.");
}
foreach (['admin', 'agente'] as $role) {
    foreach (['pm.proyectos.create', 'pm.proyectos.edit', 'pm.proyectos.delete'] as $permission) {
        proyectoValidationAssert(in_array($permission, $DEFAULT_PERMISSIONS[$role] ?? [], true), "{$role} perdió {$permission}.");
    }
}
proyectoValidationAssert(!in_array('pm.proyectos.edit', $DEFAULT_PERMISSIONS['usuario'] ?? [], true), 'El usuario común no debe editar proyectos.');

echo "ProyectoValidationTest OK\n";
