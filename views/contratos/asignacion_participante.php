<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div><h1 class="h3 mb-1 text-gray-800">Actividad del participante</h1><p class="text-muted mb-0"><?= htmlentities($contrato['numero_contrato']) ?> — <?= htmlentities($contrato['cliente_nombre']) ?></p></div>
        <div class="text-nowrap">
            <button type="button" id="exportarActividadParticipantePdf" class="btn btn-danger btn-sm mr-1"><i class="fas fa-file-pdf mr-1"></i> Exportar PDF</button>
            <a href="<?= ContratoRoutes::asignacionesContrato((int) $contrato['id']) ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Volver al contrato</a>
        </div>
    </div>

    <div class="card shadow mb-4 border-left-primary"><div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-5"><div class="small text-uppercase text-muted">Participante</div><div class="h5 mb-1 font-weight-bold text-gray-800"><i class="fas fa-user-circle text-gray-400 mr-1"></i> <?= htmlentities($participante['name']) ?></div><div class="text-muted"><?= htmlentities($participante['cargo_profesional'] ?: 'Sin cargo profesional asignado') ?></div></div>
            <div class="col-md-7 mt-3 mt-md-0"><div class="row text-center"><div class="col-4"><div class="small text-uppercase text-muted">Ejecuciones</div><div class="h5 font-weight-bold mb-0"><?= count($ejecuciones) ?></div></div><div class="col-4"><div class="small text-uppercase text-muted">Tareas</div><div class="h5 font-weight-bold mb-0"><?= count($tareas) ?></div></div><div class="col-4"><div class="small text-uppercase text-muted">Horas</div><div class="h5 font-weight-bold mb-0"><?= formatearHorasMinutosRegistro($totales['total']) ?></div></div></div></div>
        </div>
    </div></div>

    <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-layer-group mr-1"></i> Ejecuciones en las que participa</h6></div><div class="card-body"><div class="table-responsive"><table class="table table-bordered table-sm mb-0"><thead><tr><th>Ejecución</th><th>Período</th><th>Estado</th></tr></thead><tbody>
    <?php foreach ($ejecuciones as $ejecucion): ?><tr><td><?= htmlentities($ejecucion['titulo']) ?></td><td><?= !empty($ejecucion['periodo_desde']) ? date('d/m/Y', strtotime($ejecucion['periodo_desde'])) : '—' ?> — <?= !empty($ejecucion['periodo_hasta']) ? date('d/m/Y', strtotime($ejecucion['periodo_hasta'])) : '—' ?></td><td><span class="badge badge-<?= ContratoEjecucionConfig::badge($ejecucion['estado']) ?>"><?= htmlentities(ContratoEjecucionConfig::etiqueta($ejecucion['estado'])) ?></span></td></tr><?php endforeach; ?>
    <?php if (!$ejecuciones): ?><tr><td colspan="3" class="text-center text-muted">Sin ejecuciones asociadas.</td></tr><?php endif; ?>
    </tbody></table></div></div></div>

    <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tasks mr-1"></i> Tareas contractuales asignadas</h6></div><div class="card-body"><div class="table-responsive"><table class="table table-bordered table-sm mb-0"><thead><tr><th>Tarea</th><th>Ejecución</th><th>Período</th><th>Estimación vs. real</th><th>Estado</th><th>Registros</th></tr></thead><tbody>
    <?php foreach ($tareas as $tarea): ?><?php $vencida = !empty($tarea['fecha_limite']) && $tarea['fecha_limite'] < date('Y-m-d') && !in_array($tarea['estado'], ['completada', 'cancelada'], true); ?><tr class="<?= $vencida ? 'table-danger' : '' ?>"><td><strong><?= htmlentities($tarea['titulo']) ?></strong><?php if (!empty($tarea['tarea_catalogo_nombre'])): ?><br><small class="text-muted"><?= htmlentities($tarea['tarea_catalogo_nombre']) ?></small><?php endif; ?></td><td><?= htmlentities($tarea['ejecucion_titulo'] ?? 'Asignación histórica sin ejecución') ?></td><td><?= !empty($tarea['fecha_inicio']) ? date('d/m/Y', strtotime($tarea['fecha_inicio'])) : '—' ?> — <?= !empty($tarea['fecha_limite']) ? date('d/m/Y', strtotime($tarea['fecha_limite'])) : '—' ?></td><td><?php $resumenEstimacion = $tarea['resumen_estimacion']; include __DIR__.'/_resumen_estimacion_tarea.php'; ?></td><td><span class="badge <?= contratos_asignaciones_estado_badge($tarea['estado']) ?>"><?= htmlentities(contratos_asignaciones_estado_label($tarea['estado'])) ?></span></td><td><?= (int) $tarea['registros_total'] ?></td></tr><?php endforeach; ?>
    <?php if (!$tareas): ?><tr><td colspan="6" class="text-center text-muted">No tiene tareas contractuales asignadas en este contrato.</td></tr><?php endif; ?>
    </tbody></table></div></div></div>

    <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-clock mr-1"></i> Registros de horas</h6></div><div class="card-body"><div class="table-responsive"><table class="table table-bordered table-sm mb-0"><thead><tr><th>Fecha</th><th>Ejecución</th><th>Asignación</th><th>Actividad</th><th>Inicio</th><th>Fin</th><th>H. normales</th><th>H. extras</th><th>Total</th><th>Comentario</th><th>Enlace</th></tr></thead><tbody>
    <?php foreach ($registros as $registro): ?><tr class="<?= !empty($registro['excluida_contrato']) ? 'table-secondary' : '' ?>"><td><?= date('d/m/Y', strtotime($registro['fecha_actividad'])) ?><?php if (!empty($registro['excluida_contrato'])): ?><br><span class="badge badge-secondary">Excl. contrato</span><?php endif; ?></td><td><?= htmlentities($registro['ejecucion_titulo'] ?? '—') ?></td><td><?= htmlentities($registro['asignacion_titulo'] ?? '—') ?></td><td><?= htmlentities($registro['actividad_nombre'] ?? '—') ?></td><td><?= htmlentities(substr($registro['hora_inicio'] ?? '', 0, 5)) ?: '—' ?></td><td><?= htmlentities(substr($registro['hora_fin'] ?? '', 0, 5)) ?: '—' ?></td><td><?= $registro['horas_normales'] > 0 ? formatearHorasMinutosRegistro((float) $registro['horas_normales']) : '—' ?></td><td><?= $registro['horas_extras'] > 0 ? '<span class="badge badge-warning">'.formatearHorasMinutosRegistro((float) $registro['horas_extras']).'</span>' : '—' ?></td><td><strong><?= formatearHorasMinutosRegistro((float) $registro['horas_total']) ?></strong></td><td><?= !empty($registro['comentario_adicional']) ? nl2br(htmlentities($registro['comentario_adicional'])) : '—' ?></td><td><?php if (!empty($registro['enlace'])): ?><a href="<?= htmlentities($registro['enlace']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary"><i class="fas fa-external-link-alt"></i></a><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
    <?php if (!$registros): ?><tr><td colspan="11" class="text-center text-muted">Este participante todavía no registró horas en el contrato.</td></tr><?php endif; ?>
    </tbody><?php if ($registros): ?><tfoot><tr class="table-light font-weight-bold"><td colspan="6" class="text-right">Totales</td><td><?= formatearHorasMinutosRegistro($totales['normales']) ?></td><td><?= formatearHorasMinutosRegistro($totales['extras']) ?></td><td><?= formatearHorasMinutosRegistro($totales['total']) ?></td><td colspan="2" class="small text-muted">En contrato: <?= formatearHorasMinutosRegistro($totales['en_contrato']) ?></td></tr></tfoot><?php endif; ?></table></div></div></div>
</div>
<?php include 'components/footer.php'; ?>
</div></div></div>
<?php include 'components/scripts.php'; ?>
<?php
$logoPdfPath = dirname(__DIR__, 2).'/img/logo-sidebar.png';
$datosPdfParticipante = [
    'logo' => is_file($logoPdfPath) ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($logoPdfPath)) : '',
    'generado' => date('d/m/Y H:i'),
    'contrato' => $contrato,
    'participante' => $participante,
    'ejecuciones' => $ejecuciones,
    'tareas' => $tareas,
    'registros' => $registros,
    'totales' => $totales,
];
?>
<script type="application/json" id="actividadParticipantePdfData"><?= json_encode($datosPdfParticipante, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="assets/lib/pdfmake/pdfmake.min.js"></script>
<script src="assets/lib/pdfmake/vfs_fonts.js"></script>
<script src="assets/js/contratos-participante-pdf.js?v=<?= (int) (@filemtime(dirname(__DIR__, 2).'/assets/js/contratos-participante-pdf.js') ?: 1) ?>"></script>
</body></html>
