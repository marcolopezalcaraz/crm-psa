<?php

$root = dirname(__DIR__, 2);
$errores = [];
$archivos = [
    'sql/usuarios_cargo_profesional.sql',
    'app/Contratos/ContratoTaskPolicy.php',
    'app/Contratos/ContratoAsignacionService.php',
    'app/Usuarios/UsuarioRepository.php',
    'app/Usuarios/UsuarioService.php',
    'app/Http/Actions/contratos-ejecucion-ver.php',
    'app/Http/Actions/contratos-asignacion-crear.php',
    'app/Http/Actions/contratos-asignacion-editar.php',
    'views/catalogos/usuarios.php',
    'assets/js/usuarios-catalogo.js',
    'views/contratos/ejecucion_ver.php',
    'views/contratos/usuario_asignaciones.php',
];

foreach ($archivos as $archivo) {
    if (!is_file($root.'/'.$archivo)) {
        $errores[] = "Falta {$archivo}.";
    }
}

$migracion = file_get_contents($root.'/sql/usuarios_cargo_profesional.sql');
$politica = file_get_contents($root.'/app/Contratos/ContratoTaskPolicy.php');
$servicio = file_get_contents($root.'/app/Contratos/ContratoAsignacionService.php');
$usuarios = file_get_contents($root.'/views/catalogos/usuarios.php');
$usuariosJs = file_get_contents($root.'/assets/js/usuarios-catalogo.js');
$ejecucion = file_get_contents($root.'/views/contratos/ejecucion_ver.php');
$misAsignaciones = file_get_contents($root.'/views/contratos/usuario_asignaciones.php');
$crear = file_get_contents($root.'/app/Http/Actions/contratos-asignacion-crear.php');
$editar = file_get_contents($root.'/app/Http/Actions/contratos-asignacion-editar.php');

foreach (['cargo_profesional_id', 'nivel_jerarquico', 'fk_users_cargo_profesional'] as $marca) {
    if (!str_contains($migracion, $marca)) $errores[] = "La migración no contiene {$marca}.";
}
foreach (['NIVEL_JUNIOR', 'NIVEL_SENIOR', 'puedeVerEjecucion', 'puedeCrearTarea', 'puedeEditarTarea', 'usuariosAsignables', 'esParticipanteActivo'] as $marca) {
    if (!str_contains($politica, $marca)) $errores[] = "La política no contiene {$marca}.";
}
if (!str_contains($politica, "participante['departamento_id']") || !str_contains($politica, "participante['nivel_jerarquico']")) {
    $errores[] = 'La delegación no restringe departamento y jerarquía del destinatario.';
}
if (!str_contains($politica, '[self::NIVEL_JUNIOR, self::NIVEL_SENIOR]')) {
    $errores[] = 'La delegación del Senior no admite Juniors y otros Seniors de su equipo.';
}
if (!str_contains($servicio, 'Juniors o Seniors de su departamento')) {
    $errores[] = 'La validación del servicio no informa la regla vigente para Juniors y Seniors.';
}
if (!str_contains($servicio, 'ContratoTaskPolicy::responsablesPermitidos') || !str_contains($servicio, 'ContratoTaskPolicy::puedeEditarTarea')) {
    $errores[] = 'El servicio no revalida la delegación ni la edición en el servidor.';
}
if (!str_contains($usuarios, 'name="cargo_profesional_id"') || !str_contains($usuarios, 'Cargo profesional')) {
    $errores[] = 'El catálogo de usuarios no permite administrar el cargo profesional.';
}
if (!str_contains($usuariosJs, "rol.value === 'usuario'") || !str_contains($usuariosJs, 'cargo.required')) {
    $errores[] = 'El formulario no marca el cargo como obligatorio para el rol Usuario.';
}
if (!str_contains($ejecucion, '$puede_crear_tareas') || !str_contains($ejecucion, '$puede_editar_tarea')) {
    $errores[] = 'La ejecución no aplica la autorización contextual en sus acciones.';
}
if (!str_contains($misAsignaciones, 'Gestionar tareas') || !str_contains($misAsignaciones, "['puede_gestionar_tareas']")) {
    $errores[] = 'El Senior no tiene acceso directo a la gestión desde sus ejecuciones habilitadas.';
}
if (!str_contains($crear, "requirePermission('contratos_asignaciones.view')") || !str_contains($crear, 'puedeCrearTarea')) {
    $errores[] = 'El alta de tareas no admite la excepción contextual de Seniors.';
}
if (!str_contains($editar, "requirePermission('contratos_asignaciones.view')") || !str_contains($editar, 'puedeEditarTarea')) {
    $errores[] = 'La edición de tareas propias no aplica la política contextual.';
}

if ($errores) {
    fwrite(STDERR, implode(PHP_EOL, $errores).PHP_EOL);
    exit(1);
}

echo "ContratoDelegacionCargo: OK\n";
