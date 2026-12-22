<?php
/**
 * Toast simple de éxito al registrar, editar o eliminar actividades.
 * Lee $toast_actividad_mensaje o parámetros GET (success/message, mensaje).
 */

if (!isset($toast_actividad_mensaje)) {
    $toast_actividad_mensaje = '';
}

if ($toast_actividad_mensaje === '' && isset($_GET['success']) && $_GET['success'] === '1' && !empty($_GET['message'])) {
    $toast_actividad_mensaje = urldecode((string) $_GET['message']);
} elseif ($toast_actividad_mensaje === '' && isset($_GET['success']) && $_GET['success'] === 'actividad_registrada') {
    $toast_actividad_mensaje = 'Actividad registrada exitosamente desde el dashboard.';
} elseif ($toast_actividad_mensaje === '' && isset($_GET['mensaje'])) {
    switch ($_GET['mensaje']) {
        case 'eliminado':
            $toast_actividad_mensaje = 'Actividad eliminada exitosamente.';
            break;
        case 'actividad_actualizada':
            $toast_actividad_mensaje = 'Actividad actualizada exitosamente.';
            break;
    }
}

if ($toast_actividad_mensaje === '') {
    return;
}
?>

<div class="actividad-toast-container">
    <div id="toastActividadExito" class="toast" role="alert">
        <div class="toast-header bg-success text-white">
            <strong class="mr-auto"><i class="fas fa-check-circle"></i> Éxito</strong>
            <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body" id="toastActividadMensaje"><?= htmlspecialchars($toast_actividad_mensaje) ?></div>
    </div>
</div>
<script src="assets/js/actividad-toast.js"></script>
