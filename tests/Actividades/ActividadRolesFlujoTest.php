<?php

$root = dirname(__DIR__, 2);
$errors = [];

$checks = [
    'app/Actividades/ProfileDashboardController.php' => "requirePermission('perfil.view')",
    'app/Dashboards/AgenteDashboardController.php' => "requirePermission('dashboard.agente')",
    'app/Pages/admin-agente-dashboard.php' => "requirePermission('dashboard.agente')",
    'app/Pages/detallado-dashboard.php' => "requirePermission('detallado.view')",
    'app/Pages/admin-detallado-dashboard.php' => "requirePermission('detallado.view')",
    'app/Http/Actions/eliminar-actividad.php' => "requirePermission('actividades.delete')",
];

foreach ($checks as $file => $needle) {
    $path = $root . '/' . $file;
    if (!is_file($path) || strpos(file_get_contents($path), $needle) === false) {
        $errors[] = "Falta la protección {$needle} en {$file}.";
    }
}

$module = file_get_contents($root . '/includes/actividades_module.php');
foreach ([
    'RegistroContextoRepository.php',
    'UsuarioHistorialRepository.php',
    'AgenteDashboardRepository.php',
    'DetalladoDashboardRepository.php',
    'DetalladoDashboardController.php',
] as $dependency) {
    if (strpos($module, $dependency) === false) {
        $errors[] = "El módulo no carga {$dependency}.";
    }
}

$profile = file_get_contents($root . '/views/actividades/profile.php');
if (strpos($profile, "_profile_modales_edicion.php") === false) {
    $errors[] = 'El perfil no delega los modales de edición.';
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}

echo "ActividadRolesFlujo: OK\n";
