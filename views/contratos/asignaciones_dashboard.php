<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<link rel="stylesheet" href="assets/css/contratos-asignaciones.css">
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">

                <?php if ($mensaje): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje) ?>
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
                <?php endif; ?>
                <?php if ($mensaje_error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                </div>
                <?php endif; ?>

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Asignación por Contrato</h1>
                    <span class="text-muted">Cree una ejecución dentro del contrato y planifique sus tareas.</span>
                </div>

                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Contratos vigentes</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_contratos ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Contratos ≥ 80% horas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $contratos_alerta ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Tareas activas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_asignaciones_activas ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Horas cargadas / presup.</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    <?= number_format($total_horas_cargadas, 1) ?> / <?= number_format($total_horas_presupuestadas, 1) ?> h
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-contract"></i> Contratos — ejecuciones y control de horas</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap align-items-center border rounded bg-light px-3 py-2 mb-3" aria-label="Leyenda de acciones">
                            <span class="font-weight-bold text-primary mr-3 mb-1 mb-md-0"><i class="fas fa-info-circle mr-1"></i> Acciones:</span>
                            <span class="mr-4 mb-1 mb-md-0"><span class="btn btn-warning btn-sm disabled mr-1" aria-hidden="true"><i class="fas fa-layer-group"></i></span> Gestionar ejecuciones</span>
                            <span class="mr-4 mb-1 mb-md-0"><span class="btn btn-info btn-sm disabled mr-1" aria-hidden="true"><i class="fas fa-eye"></i></span> Ver seguimiento operativo</span>
                            <span class="mb-1 mb-md-0"><span class="btn btn-secondary btn-sm disabled mr-1" aria-hidden="true"><i class="fas fa-file-contract"></i></span> Ver detalle del contrato</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm" id="tablaContratos" width="100%">
                                <thead>
                                    <tr>
                                        <th>Contrato</th>
                                        <th>Cliente</th>
                                        <th>Presupuestadas</th>
                                        <th>Cargadas</th>
                                        <th>Disponible / Exceso</th>
                                        <th>Uso</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($contratos_con_asignacion as $c): ?>
                                    <?php
                                        $pct = $c['porcentaje_uso'];
                                        $barClass = contratos_asignaciones_bar_class($pct);
                                        $pctDisplay = $pct !== null ? $pct . '%' : '—';
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlentities($c['numero_contrato']) ?></strong></td>
                                        <td><?= htmlentities($c['cliente_nombre']) ?></td>
                                        <td><?= number_format((float) $c['horas_estimadas'], 1) ?> h</td>
                                        <td><?= number_format((float) $c['horas_cargadas'], 1) ?> h</td>
                                        <td>
                                            <?php if($c['horas_restantes']===null):?>—<?php elseif($c['horas_restantes']<0):?><span class="text-danger font-weight-bold">+<?=number_format(abs($c['horas_restantes']),1)?> h exceso</span><?php else:?><span class="text-success"><?=number_format($c['horas_restantes'],1)?> h disponibles</span><?php endif;?>
                                        </td>
                                        <td style="min-width:140px">
                                            <?php if ($pct !== null): ?>
                                            <div class="progress" style="height:18px">
                                                <div class="progress-bar <?= $barClass ?>" style="width:<?= min(100, $pct) ?>%"><?= $pctDisplay ?></div>
                                            </div>
                                            <?php else: ?>
                                            <span class="text-muted">Sin horas presup.</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= ContratoRoutes::ejecuciones((int)$c['id']) ?>" class="btn btn-warning btn-sm" title="Gestionar ejecuciones" aria-label="Gestionar ejecuciones">
                                                <i class="fas fa-layer-group"></i>
                                            </a>
                                            <a href="<?= ContratoRoutes::asignacionesContrato((int)$c['id']) ?>" class="btn btn-info btn-sm" title="Ver seguimiento operativo" aria-label="Ver seguimiento operativo">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= ContratoRoutes::detalle((int)$c['id']) ?>" class="btn btn-secondary btn-sm" title="Ver detalle del contrato" aria-label="Ver detalle del contrato">
                                                <i class="fas fa-file-contract"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            <?php include 'components/footer.php'; ?>
        </div>
    </div>
    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>
    <?php if ($include_datatables): ?>
    <script src="assets/js/contratos-asignaciones-dashboard.js"></script>
    <?php endif; ?>
</body>
</html>
