<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$view = (string) file_get_contents($root.'/views/contratos/usuario_asignaciones.php');
$js = (string) file_get_contents($root.'/assets/js/contratos-usuario-consulta.js');
$css = (string) file_get_contents($root.'/assets/css/contratos-usuario-consulta.css');
$errors = [];

foreach (['tablaEjecucionesHabilitadas', 'tablaTareasContractuales', 'contratosUsuarioExportData', "'userName'=>\$user_name"] as $marker) {
    if (!str_contains($view, $marker)) $errors[] = 'Falta configuración de exportación en la vista: '.$marker;
}
foreach (["extend:'excelHtml5'", "extend:'pdfHtml5'", "'Ejecuciones_habilitadas'", "'Mis_tareas_contractuales'", "filename:fileName+'_'+safeUserName", "page:'all'", 'columns:columns'] as $marker) {
    if (!str_contains($js, $marker)) $errors[] = 'Falta configuración de exportación: '.$marker;
}
if (!str_contains($js, "[0,1,2,3,4,5,6]") || !str_contains($js, "[0,1,2,3,4,5]")) {
    $errors[] = 'Las exportaciones no excluyen correctamente las columnas de acciones.';
}
foreach (['.contract-table-toolbar', '.btn-contract-export--excel', '.btn-contract-export--pdf'] as $marker) {
    if (!str_contains($css, $marker)) $errors[] = 'Falta estilo para la exportación: '.$marker;
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors).PHP_EOL);
    exit(1);
}
echo "ContratoUsuarioExport: OK\n";
