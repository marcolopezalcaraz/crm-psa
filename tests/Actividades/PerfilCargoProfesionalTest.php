<?php

$root = dirname(__DIR__, 2);
$controller = file_get_contents($root.'/app/Actividades/ProfileDashboardController.php');
$view = file_get_contents($root.'/views/actividades/profile.php');

if (!str_contains($controller, 'LEFT JOIN cargos_profesionales cp ON u.cargo_profesional_id = cp.id')) {
    throw new RuntimeException('El perfil no consulta el cargo profesional del usuario');
}
if (!str_contains($controller, 'cp.nombre AS cargo_profesional_nombre')) {
    throw new RuntimeException('El perfil no expone el nombre del cargo profesional');
}
if (!str_contains($view, 'Cargo profesional:') || !str_contains($view, "\$user['cargo_profesional_nombre']")) {
    throw new RuntimeException('La información del usuario no muestra su cargo profesional');
}

echo "PerfilCargoProfesionalTest OK\n";
