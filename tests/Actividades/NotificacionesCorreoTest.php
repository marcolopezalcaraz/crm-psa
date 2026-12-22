<?php

$root = dirname(__DIR__, 2);
$errors = [];

$registro = file_get_contents($root . '/app/Http/Actions/registrar-actividad.php');
$correo = file_get_contents($root . '/app/Operations/enviar_actividades_email.php');
$notificaciones = file_get_contents($root . '/includes/contratos_asignaciones_notificaciones_helper.php');
$perfil = file_get_contents($root . '/views/actividades/profile.php');
$perfilEmailJs = file_get_contents($root . '/assets/js/actividades-profile-email.js');

if (strpos($registro, 'contratos_asignaciones_notificar_responsable_horas_cargadas') === false) {
    $errors[] = 'El registro contractual no notifica al responsable.';
}
if (strpos($registro, "tipo_registro']??'')==='contrato'") === false) {
    $errors[] = 'La notificación no está limitada al flujo contractual.';
}
if (strpos($correo, "requirePermission('perfil.view')") === false) {
    $errors[] = 'El envío por correo no exige acceso al perfil.';
}
if (strpos($correo, "REQUEST_METHOD'] !== 'POST'") === false) {
    $errors[] = 'El envío por correo no exige POST.';
}
foreach ([$correo, $notificaciones] as $source) {
    if (strpos($source, 'calcularHorasNormalesYExtrasRegistro') === false) {
        $errors[] = 'Un flujo de correo no usa el cálculo unificado de horas.';
    }
}
foreach (['contacto4@example.invalid', 'contacto5@example.invalid', 'btn-agregar-email-cc'] as $marca) {
    if (!str_contains($perfil, $marca)) {
        $errors[] = "El formulario de correo no contiene {$marca}.";
    }
}
if (!str_contains($perfil, 'id="email_cc_enviar" class="form-control" value=""')
    || !str_contains($perfilEmailJs, "campoCc.value = ''")
    || !str_contains($perfilEmailJs, 'yaExiste')) {
    $errors[] = 'El campo CC no inicia vacío o los botones permiten destinatarios duplicados.';
}

$duplicates = 0;
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php' || str_contains($file->getPathname(), DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR)) {
        continue;
    }
    $contents = file_get_contents($file->getPathname());
    $duplicates += preg_match_all('/function\s+calcularHorasNormalesYExtrasRegistro\s*\(/', $contents);
}
if ($duplicates !== 1) {
    $errors[] = "Se esperaban 1 definición del cálculo de horas y se encontraron {$duplicates}.";
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}

echo "NotificacionesCorreo: OK\n";
