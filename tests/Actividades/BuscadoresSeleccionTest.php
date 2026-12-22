<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$errors = [];

$registro = file_get_contents($root . '/views/components/actividad-registro-modal.php');
$edicion = file_get_contents($root . '/views/actividades/_profile_modales_edicion.php');
$css = file_get_contents($root . '/assets/css/actividad-modal-unificado.css');
$registroJs = file_get_contents($root . '/assets/js/actividad-modal-unificado.js');
$edicionJs = file_get_contents($root . '/assets/js/actividades-profile-edicion.js');

if (!str_contains($registro, 'id="modalRegistroUnificadoLabel">Registrar nueva actividad</h5>')
    || !str_contains($registro, '<div class="modal-header activity-picker-modal__header">')) {
    $errors[] = 'El formulario de registro no usa la cabecera institucional compartida.';
}

foreach ([$registro, $edicion] as $view) {
    if (substr_count($view, 'activity-picker-modal') < 2) {
        $errors[] = 'Los buscadores de clientes y actividades no comparten la estructura visual.';
    }
    if (!str_contains($view, 'activity-picker-modal__filters') || !str_contains($view, 'activity-picker-modal__results')) {
        $errors[] = 'No se distinguen visualmente los filtros de los resultados.';
    }
    if (!str_contains($view, 'js-picker-result-count')) {
        $errors[] = 'Falta el contador accesible de resultados.';
    }
}

foreach (['.activity-picker-modal__header', '.activity-picker-modal__filters', '.activity-picker-modal__list .list-group-item:hover'] as $selector) {
    if (!str_contains($css, $selector)) {
        $errors[] = "Falta el estilo {$selector}.";
    }
}

if (!str_contains($registroJs, "contador.textContent") || !str_contains($edicionJs, "contador.textContent")) {
    $errors[] = 'Los contadores no se actualizan al filtrar.';
}
if (!str_contains($edicionJs, 'etiqueta.textContent')) {
    $errors[] = 'La edición no inserta los nombres de resultados como texto seguro.';
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, array_unique($errors)) . PHP_EOL);
    exit(1);
}

echo "Buscadores de selección: OK\n";
