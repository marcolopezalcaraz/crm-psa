<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<?php if($modal):?><link rel="stylesheet" href="assets/css/contrato-tarea-modal-document.css?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/css/contrato-tarea-modal-document.css') ?: 1) ?>"><?php endif;?>
<body id="page-top" class="<?=$modal?'contrato-task-modal-document':''?>">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">

                <?php if ($mensaje): ?>
                <div class="alert alert-success alert-dismissible fade show"><?= htmlentities($mensaje) ?><button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
                <?php endif; ?>

                <div class="d-sm-flex align-items-center justify-content-between mb-4 contrato-task-page-heading">
                    <h1 class="h3 mb-0 text-gray-800">
                        <?= $modo === 'detalle' ? 'Detalle de Asignación' : 'Asignaciones del Contrato' ?>
                    </h1>
                    <div>
                        <?php if ($modo === 'detalle' && !empty($puede_ver_ejecucion) && !empty($asignacion['ejecucion_id'])): ?>
                        <a href="<?=ContratoRoutes::ejecucion((int)$asignacion['ejecucion_id'])?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver a ejecución</a>
                        <?php elseif ($modo === 'detalle'): ?>
                        <a href="<?=ContratoRoutes::misAsignaciones()?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver a mis asignaciones</a>
                        <?php else: ?>
                        <a href="<?=ContratoRoutes::asignaciones()?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <?php
                        $numero = $modo === 'detalle' ? $asignacion['numero_contrato'] : $contrato['numero_contrato'];
                        $cliente = $modo === 'detalle' ? $asignacion['cliente_nombre'] : $contrato['cliente_nombre'];
                        ?>
                        <h5 class="text-primary"><?= htmlentities($numero) ?> — <?= htmlentities($cliente) ?></h5>
                        <div class="row mt-3">
                            <div class="col-md-3"><strong>Presupuestadas:</strong> <?= number_format($horas_presupuestadas, 1) ?> h</div>
                            <div class="col-md-3"><strong>Cargadas:</strong> <?= number_format($horas_cargadas_contrato, 1) ?> h</div>
                            <div class="col-md-3"><strong><?= $horas_presupuestadas > 0 && $horas_cargadas_contrato > $horas_presupuestadas ? 'Exceso:' : 'Disponibles:' ?></strong>
                                <?= $horas_presupuestadas > 0 ? number_format(abs($horas_presupuestadas - $horas_cargadas_contrato), 1) . ' h' : '—' ?>
                            </div>
                            <div class="col-md-3"><strong>Uso:</strong> <?= $porcentaje !== null ? $porcentaje . '%' : '—' ?></div>
                        </div>
                        <?php if ($porcentaje !== null): ?>
                        <div class="progress mt-2" style="height:22px">
                            <div class="progress-bar <?= contratos_asignaciones_bar_class($porcentaje) ?>" style="width:<?= min(100, $porcentaje) ?>%">
                                <?= $porcentaje ?>%
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (!empty($puede_ver_economia)): ?>
                <div class="card shadow mb-4 border-left-danger">
                    <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-danger">
                            <i class="fas fa-lock mr-1"></i> Resumen económico confidencial
                        </h6>
                        <?php if (!empty($economia_disponible)): ?>
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalConfigurarRentabilidad">
                            <i class="fas fa-cog mr-1"></i> Configurar rentabilidad
                        </button>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if (empty($economia_disponible) || !$resumen_economico): ?>
                            <div class="alert alert-warning mb-0">
                                El control económico todavía no está disponible en esta instalación.
                            </div>
                        <?php else: ?>
                            <?php
                            $margenClass = $resumen_economico['margen_pyg'] >= 0 ? 'text-success' : 'text-danger';
                            $datosIncompletos = $resumen_economico['horas_sin_costo'] > 0 || $resumen_economico['horas_sin_cargo'] > 0;
                            ?>
                            <div class="row">
                                <div class="col-xl-3 col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        <div class="small text-uppercase text-muted">Valor contratado</div>
                                        <div class="h5 mb-0 font-weight-bold">Gs. <?= number_format((float) $resumen_economico['ingreso_pyg'], 0, ',', '.') ?></div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        <div class="small text-uppercase text-muted">Costo laboral</div>
                                        <div class="h5 mb-0 font-weight-bold text-danger">Gs. <?= number_format((float) $resumen_economico['costo_pyg'], 0, ',', '.') ?></div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        <div class="small text-uppercase text-muted">Margen estimado</div>
                                        <div class="h5 mb-0 font-weight-bold <?= $margenClass ?>">Gs. <?= number_format((float) $resumen_economico['margen_pyg'], 0, ',', '.') ?></div>
                                    </div>
                                </div>
                                <div class="col-xl-3 col-md-6 mb-3">
                                    <div class="border rounded p-3 h-100">
                                        <div class="small text-uppercase text-muted">Margen sobre contrato %</div>
                                        <div class="h5 mb-0 font-weight-bold <?= $margenClass ?>">
                                            <?= $resumen_economico['margen_porcentaje'] !== null ? number_format((float) $resumen_economico['margen_porcentaje'], 1, ',', '.') . '%' : '—' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if ($datosIncompletos): ?>
                            <div class="alert alert-warning py-2">
                                <strong>Resultado provisional.</strong>
                                <?php if ($resumen_economico['horas_sin_costo'] > 0): ?>
                                    Hay <?= number_format((float) $resumen_economico['horas_sin_costo'], 1, ',', '.') ?> h sin costo interno vigente.
                                <?php endif; ?>
                                <?php if ($resumen_economico['horas_sin_cargo'] > 0): ?>
                                    Hay <?= number_format((float) $resumen_economico['horas_sin_cargo'], 1, ',', '.') ?> h sin cargo profesional.
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-lg-7 mb-3 mb-lg-0">
                                    <h6 class="font-weight-bold text-gray-800">Costo por usuario</h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Usuario</th>
                                                    <th>Cargo</th>
                                                    <th>Actividades</th>
                                                    <th>Horas</th>
                                                    <th>Costo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($resumen_economico['por_usuario'] as $filaUsuario): ?>
                                                <tr>
                                                    <td><?= htmlentities($filaUsuario['usuario_nombre']) ?></td>
                                                    <td><?= htmlentities($filaUsuario['cargo_nombre']) ?></td>
                                                    <td><?= (int) $filaUsuario['actividades'] ?></td>
                                                    <td><?= number_format((float) $filaUsuario['horas'], 1, ',', '.') ?> h</td>
                                                    <td>Gs. <?= number_format((float) $filaUsuario['costo_pyg'], 0, ',', '.') ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php if (empty($resumen_economico['por_usuario'])): ?>
                                                <tr><td colspan="5" class="text-center text-muted">Todavía no hay horas cargadas.</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <h6 class="font-weight-bold text-gray-800">Horas y costo por cargo</h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Cargo</th>
                                                    <th>Presup.</th>
                                                    <th>Reales</th>
                                                    <th>Saldo</th>
                                                    <th>Costo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($resumen_economico['por_cargo'] as $filaCargo): ?>
                                                <tr>
                                                    <td><?= htmlentities($filaCargo['cargo_nombre']) ?></td>
                                                    <td><?= number_format((float) $filaCargo['horas_presupuestadas'], 1, ',', '.') ?> h</td>
                                                    <td><?= number_format((float) $filaCargo['horas_reales'], 1, ',', '.') ?> h</td>
                                                    <td class="<?= $filaCargo['disponibles'] < 0 ? 'text-danger' : 'text-success' ?>">
                                                        <?= number_format((float) $filaCargo['disponibles'], 1, ',', '.') ?> h
                                                    </td>
                                                    <td>Gs. <?= number_format((float) $filaCargo['costo_pyg'], 0, ',', '.') ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php if (empty($resumen_economico['por_cargo'])): ?>
                                                <tr><td colspan="5" class="text-center text-muted">Sin presupuesto por cargo.</td></tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="small text-muted mt-3">
                                Valores internos expresados en guaraníes. El costo y el margen solo son visibles para administradores.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($modo === 'detalle'): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary"><?= htmlentities($asignacion['titulo']) ?></h6>
                        <div>
                            <span class="badge badge-light">Solo lectura</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Ejecución:</strong> <?=htmlspecialchars($asignacion['ejecucion_titulo']??'Asignación histórica sin ejecución')?></p>
                                <p><strong>Responsables:</strong> <?=htmlspecialchars(implode(', ',array_column($responsables_asignacion??[['name'=>$asignacion['usuario_nombre']]],'name')))?></p>
                                <p><strong>Tarea contractual:</strong> <?= htmlentities($asignacion['tarea_catalogo_nombre'] ?? $asignacion['titulo']) ?></p>
                                <p><strong>Asignado por:</strong> <?= htmlentities($asignacion['asignado_por_nombre']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Estado:</strong>
                                    <span class="badge <?= contratos_asignaciones_estado_badge($asignacion['estado']) ?>">
                                        <?= contratos_asignaciones_estado_label($asignacion['estado']) ?>
                                    </span>
                                </p>
                                <div class="mb-3"><strong>Estimación vs. horas reales:</strong><?php $resumenEstimacion=$asignacion['resumen_estimacion'];include __DIR__.'/_resumen_estimacion_tarea.php';?></div>
                                <?php $hrsReg=(float)($asignacion['horas_registradas']??0);$hrsContrato=(float)$asignacion['horas_cargadas'];?>
                                <?php if ($hrsReg > $hrsContrato): ?>
                                    <p><small class="text-muted"><?= number_format($hrsReg, 1) ?> h registradas en total; <?=number_format($hrsContrato,1)?> h contabilizadas en el contrato.</small></p>
                                <?php endif; ?>
                                <?php if ($asignacion['estado'] === 'cancelada' && !empty($asignacion['cancelacion_horas'])): ?>
                                <p><strong>Al cancelar:</strong>
                                    <?= htmlentities(contratos_asignaciones_cancelacion_horas_label($asignacion['cancelacion_horas'])) ?>
                                </p>
                                <?php endif; ?>
                                <?php if ($asignacion['fecha_limite']): ?>
                                <p><strong>Fecha límite:</strong> <?= date('d/m/Y', strtotime($asignacion['fecha_limite'])) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php if ($asignacion['descripcion']): ?>
                        <hr><p><?= nl2br(htmlentities($asignacion['descripcion'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php else: ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users mr-1"></i> Participantes del contrato</h6></div>
                    <div class="card-body">
                        <p class="small text-muted mb-3">Resumen de participantes habilitados y las horas que registraron en el contrato.</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Participante</th>
                                        <th>Cargo profesional</th>
                                        <th>Horas cargadas</th>
                                        <th>Registros</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($participantes_resumen as $participante): ?>
                                    <tr>
                                        <td><i class="fas fa-user-circle text-gray-400 mr-1"></i> <?= htmlentities($participante['usuario_nombre']) ?></td>
                                        <td><?= !empty($participante['cargo_profesional']) ? htmlentities($participante['cargo_profesional']) : '<span class="text-muted">Sin cargo asignado</span>' ?></td>
                                        <td><?= number_format((float) $participante['horas_cargadas'], 1) ?> h</td>
                                        <td><?= (int) $participante['registros_total'] ?></td>
                                        <td>
                                            <a href="<?= ContratoRoutes::participante((int) $contrato_id, (int) $participante['usuario_id']) ?>" class="btn btn-info btn-sm" title="Ver actividad del participante"><i class="fas fa-eye mr-1"></i> Ver actividad</a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($participantes_resumen)): ?>
                                    <tr><td colspan="5" class="text-center text-muted">Sin participantes activos para este contrato.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($modo === 'contrato'): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-tasks mr-1"></i> Tareas contractuales</h6></div>
                    <div class="card-body">
                        <p class="small text-muted mb-3">Planificación contractual del equipo. Esta información es de solo lectura.</p>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead><tr><th>Tarea</th><th>Ejecución</th><th>Responsables</th><th>Período</th><th>Estimación vs. real</th><th>Estado</th><th>Registros</th></tr></thead>
                                <tbody>
                                <?php foreach ($tareas_contractuales as $tarea): ?>
                                    <?php $vencida = !empty($tarea['fecha_limite']) && $tarea['fecha_limite'] < date('Y-m-d') && !in_array($tarea['estado'], ['completada', 'cancelada'], true); ?>
                                    <tr class="<?= $vencida ? 'table-danger' : '' ?>">
                                        <td><strong><?= htmlentities($tarea['titulo']) ?></strong><?php if (!empty($tarea['tarea_catalogo_nombre'])): ?><br><small class="text-muted"><?= htmlentities($tarea['tarea_catalogo_nombre']) ?></small><?php endif; ?></td>
                                        <td><?= htmlentities($tarea['ejecucion_titulo'] ?? 'Asignación histórica sin ejecución') ?></td>
                                        <td><?= htmlentities($tarea['responsables_nombres'] ?: '—') ?></td>
                                        <td><?= !empty($tarea['fecha_inicio']) ? date('d/m/Y', strtotime($tarea['fecha_inicio'])) : '—' ?> — <?= !empty($tarea['fecha_limite']) ? date('d/m/Y', strtotime($tarea['fecha_limite'])) : '—' ?><?= $vencida ? ' <span class="badge badge-danger">Vencida</span>' : '' ?></td>
                                        <td><?php $resumenEstimacion = $tarea['resumen_estimacion']; include __DIR__.'/_resumen_estimacion_tarea.php'; ?></td>
                                        <td><span class="badge <?= contratos_asignaciones_estado_badge($tarea['estado']) ?>"><?= htmlentities(contratos_asignaciones_estado_label($tarea['estado'])) ?></span></td>
                                        <td><?= (int) $tarea['registros_total'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($tareas_contractuales)): ?><tr><td colspan="7" class="text-center text-muted py-3">Este contrato todavía no tiene tareas contractuales.</td></tr><?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="card shadow mb-4" id="registrosHoras">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Registros de horas</h6></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <?php if ($modo === 'contrato'): ?><th>Asignación</th><?php endif; ?>
                                        <th>Actividad</th>
                                        <th>Inicio</th>
                                        <th>Fin</th>
                                        <th>H. normales</th>
                                        <th>H. extras</th>
                                        <th>Total</th>
                                        <th>Comentario</th>
                                        <th>Enlace</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($registros as $r): ?>
                                    <tr class="<?= !empty($r['excluida_contrato']) ? 'table-secondary' : '' ?>">
                                        <td>
                                            <?= date('d/m/Y', strtotime($r['fecha_actividad'])) ?>
                                            <?php if (!empty($r['excluida_contrato'])): ?>
                                            <br><span class="badge badge-secondary" title="No suma al contrato">Excl. contrato</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlentities($r['usuario_nombre']) ?></td>
                                        <?php if ($modo === 'contrato'): ?>
                                        <td><?= htmlentities($r['asignacion_titulo'] ?? '—') ?></td>
                                        <?php endif; ?>
                                        <td><?= htmlentities($r['actividad_nombre'] ?? '—') ?></td>
                                        <td><?= htmlentities(substr($r['hora_inicio'] ?? '', 0, 5)) ?: '—' ?></td>
                                        <td><?= htmlentities(substr($r['hora_fin'] ?? '', 0, 5)) ?: '—' ?></td>
                                        <td>
                                            <?php if ($r['horas_normales'] > 0): ?>
                                                <span class="text-primary"><?= formatearHorasMinutosRegistro((float) $r['horas_normales']) ?></span>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($r['horas_extras'] > 0): ?>
                                                <span class="badge badge-warning"><?= formatearHorasMinutosRegistro((float) $r['horas_extras']) ?></span>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                        <td><strong><?= formatearHorasMinutosRegistro((float) $r['horas_total']) ?></strong></td>
                                        <td class="small" style="max-width:180px">
                                            <?php if (!empty($r['comentario_adicional'])): ?>
                                                <?= nl2br(htmlentities($r['comentario_adicional'])) ?>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($r['enlace'])): ?>
                                                <a href="<?= htmlentities($r['enlace']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary" title="<?= htmlentities($r['enlace']) ?>">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($registros)): ?>
                                    <?php $colspan = $modo === 'contrato' ? 11 : 10; ?>
                                    <tr><td colspan="<?= $colspan ?>" class="text-center text-muted">Sin registros de horas aún.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                                <?php if (!empty($registros)): ?>
                                <tfoot>
                                    <tr class="table-light font-weight-bold">
                                        <td colspan="<?= $modo === 'contrato' ? 6 : 5 ?>" class="text-right">Totales (listado)</td>
                                        <td><?= formatearHorasMinutosRegistro($totales_registros['normales']) ?></td>
                                        <td><?= formatearHorasMinutosRegistro($totales_registros['extras']) ?></td>
                                        <td><?= formatearHorasMinutosRegistro($totales_registros['total']) ?></td>
                                        <td colspan="2" class="small text-muted">
                                            En contrato: <?= formatearHorasMinutosRegistro($totales_registros['en_contrato']) ?>
                                        </td>
                                    </tr>
                                </tfoot>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>

                <?php if (!empty($puede_ver_economia) && !empty($economia_disponible)): ?>
                <div class="modal fade" id="modalConfigurarRentabilidad" tabindex="-1" role="dialog" aria-labelledby="modalConfigurarRentabilidadTitulo" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 95vw;">
                        <div class="modal-content" style="height: 92vh;">
                            <div class="modal-header py-3">
                                <div>
                                    <h5 class="modal-title text-primary" id="modalConfigurarRentabilidadTitulo"><i class="fas fa-chart-line mr-2"></i>Configurar rentabilidad</h5>
                                    <small class="text-muted"><?= htmlentities($numero) ?> — <?= htmlentities($cliente) ?></small>
                                </div>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body p-0" style="overflow: hidden;">
                                <iframe
                                    id="iframeConfigurarRentabilidad"
                                    title="Configurar rentabilidad del contrato"
                                    data-src="<?= ContratoEconomicoRoutes::contrato((int) $contrato_id, ['modal' => 1]) ?>"
                                    style="width: 100%; height: 100%; border: 0;"
                                ></iframe>
                            </div>
                            <div class="modal-footer py-2">
                                <button type="button" class="btn btn-primary btn-sm" id="btnGuardarRentabilidad" disabled>
                                    <i class="fas fa-spinner fa-spin mr-1"></i> Cargando…
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div>
            <?php include 'components/footer.php'; ?>
        </div>
    </div>
    <?php include 'components/scripts.php'; ?>
    <?php if (!empty($puede_ver_economia) && !empty($economia_disponible)): ?>
    <script>
    (function () {
        var modal = $('#modalConfigurarRentabilidad');
        var iframe = document.getElementById('iframeConfigurarRentabilidad');
        var guardar = document.getElementById('btnGuardarRentabilidad');
        var enviando = false;
        if (!iframe || !guardar || !modal.length) return;

        function estadoGuardando(activo) {
            enviando = activo;
            guardar.disabled = activo;
            guardar.innerHTML = activo
                ? '<i class="fas fa-spinner fa-spin mr-1"></i> Guardando…'
                : '<i class="fas fa-save mr-1"></i> Guardar configuración';
        }

        modal.on('show.bs.modal', function () {
            if (!iframe.getAttribute('src')) {
                guardar.disabled = true;
                guardar.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Cargando…';
                iframe.setAttribute('src', iframe.getAttribute('data-src'));
            } else {
                estadoGuardando(false);
            }
        });
        guardar.addEventListener('click', function () {
            if (enviando) return;
            try {
                var formulario = iframe.contentDocument.getElementById('formConfigurarRentabilidad');
                if (!formulario) return;
                if (typeof formulario.reportValidity === 'function' && !formulario.reportValidity()) return;
                estadoGuardando(true);
                if (typeof formulario.requestSubmit === 'function') formulario.requestSubmit();
                else formulario.submit();
            } catch (error) {
                estadoGuardando(false);
            }
        });
        iframe.addEventListener('load', function () {
            try {
                var params = new URLSearchParams(iframe.contentWindow.location.search);
                if (params.get('mensaje') === 'configuracion_guardada') window.location.reload();
                var formulario = iframe.contentDocument.getElementById('formConfigurarRentabilidad');
                if (formulario && !formulario.dataset.controlEnvioPadre) {
                    formulario.dataset.controlEnvioPadre = '1';
                    formulario.addEventListener('submit', function () { estadoGuardando(true); });
                }
                estadoGuardando(false);
            } catch (error) {
                // El formulario es del mismo sistema; si el navegador impide inspeccionarlo, el modal sigue operativo.
                estadoGuardando(false);
            }
        });
    }());
    </script>
    <?php endif; ?>
</body>
</html>
