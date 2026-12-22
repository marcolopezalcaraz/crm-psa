<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-1 text-gray-800"><i class="fas fa-coins text-primary"></i> Control económico</h1>
                        <p class="text-muted mb-0">Cargos profesionales, costos comerciales y costos internos históricos.</p>
                    </div>
                    <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-sm btn-secondary"><i class="fas fa-file-contract"></i> Contratos</a>
                </div>

                <?php if (!$schema_disponible): ?>
                <div class="alert alert-warning">
                    <strong>Migración pendiente.</strong> Ejecute <code>sql/control_economico_contratos.sql</code> en la base local para habilitar este módulo.
                </div>
                <?php else: ?>
                    <?php
                    $mensajes = [
                        'cargo_guardado' => 'Cargo profesional agregado.',
                        'tarifa_guardada' => 'Nuevo costo comercial registrado.',
                        'costo_guardado' => 'Nuevo costo por hora registrado.',
                    ];
                    if (isset($mensajes[$mensaje])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensajes[$mensaje]) ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Nuevo cargo</h6></div>
                                <div class="card-body">
                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="accion" value="cargo">
                                        <div class="form-group"><label>Nombre *</label><input class="form-control" name="nombre" maxlength="100" required></div>
                                        <div class="form-group"><label>Descripción</label><input class="form-control" name="descripcion" maxlength="255"></div>
                                        <button class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Agregar cargo</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Costo por cargo</h6></div>
                                <div class="card-body">
                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="accion" value="tarifa">
                                        <div class="form-group"><label>Cargo *</label><select class="form-control" name="cargo_id" required><option value="">Seleccione</option><?php foreach ($cargos as $cargo): ?><option value="<?= (int) $cargo['id'] ?>"><?= htmlspecialchars($cargo['nombre']) ?></option><?php endforeach; ?></select></div>
                                        <div class="form-row">
                                            <div class="form-group col-8"><label>Costo/hora *</label><input type="number" min="0.01" step="0.01" class="form-control" name="tarifa_hora" required></div>
                                            <div class="form-group col-4"><label>Moneda</label><select class="form-control" name="moneda"><option>PYG</option><option>USD</option></select></div>
                                        </div>
                                        <div class="form-group"><label>Vigente desde *</label><input type="date" class="form-control" name="vigente_desde" value="<?= date('Y-m-d') ?>" required><small class="form-text text-muted">Puede registrar fechas anteriores; los períodos se ordenan automáticamente.</small></div>
                                        <button class="btn btn-info btn-block"><i class="fas fa-save"></i> Registrar costo</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow mb-4 border-left-danger">
                                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-danger">Costo por usuario</h6></div>
                                <div class="card-body">
                                    <div class="alert alert-light small"><i class="fas fa-lock"></i> Información confidencial visible únicamente para administradores.</div>
                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="accion" value="costo">
                                        <div class="form-group"><label>Usuario *</label><select class="form-control" name="usuario_id" required><option value="">Seleccione</option><?php foreach ($usuarios as $usuario): ?><option value="<?= (int) $usuario['id'] ?>"><?= htmlspecialchars($usuario['name']) ?></option><?php endforeach; ?></select></div>
                                        <div class="form-row">
                                            <div class="form-group col-8"><label>Costo/hora *</label><input type="number" min="0.01" step="0.01" class="form-control" name="costo_hora" required></div>
                                            <div class="form-group col-4"><label>Moneda</label><select class="form-control" name="moneda"><option>PYG</option><option>USD</option></select></div>
                                        </div>
                                        <div class="form-group"><label>Vigente desde *</label><input type="date" class="form-control" name="vigente_desde" value="<?= date('Y-m-d') ?>" required><small class="form-text text-muted">Puede registrar fechas anteriores; los períodos se ordenan automáticamente.</small></div>
                                        <button class="btn btn-danger btn-block"><i class="fas fa-user-lock"></i> Registrar costo</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Valores vigentes</h6></div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead><tr><th>Cargo</th><th>Costo vigente</th><th>Estado</th></tr></thead>
                                <tbody><?php foreach ($cargos as $cargo): ?><tr><td><?= htmlspecialchars($cargo['nombre']) ?></td><td><?= $cargo['tarifa_vigente'] !== null ? htmlspecialchars($cargo['tarifa_moneda']) . ' ' . number_format((float) $cargo['tarifa_vigente'], 2, ',', '.') : 'Sin costo' ?></td><td><span class="badge badge-<?= $cargo['activo'] ? 'success' : 'secondary' ?>"><?= $cargo['activo'] ? 'Activo' : 'Inactivo' ?></span></td></tr><?php endforeach; ?></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-6"><div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Historial de costos comerciales</h6></div><div class="card-body table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Cargo</th><th>Costo</th><th>Vigencia</th></tr></thead><tbody><?php foreach ($tarifas_historicas as $fila): ?><tr><td><?= htmlspecialchars($fila['cargo_nombre']) ?></td><td><?= htmlspecialchars($fila['moneda']) ?> <?= number_format((float) $fila['tarifa_hora'], 2, ',', '.') ?></td><td><?= date('d/m/Y', strtotime($fila['vigente_desde'])) ?> — <?= $fila['vigente_hasta'] ? date('d/m/Y', strtotime($fila['vigente_hasta'])) : 'Actual' ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
                        <div class="col-lg-6"><div class="card shadow mb-4 border-left-danger"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-danger">Historial confidencial de costos</h6></div><div class="card-body table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Usuario</th><th>Costo</th><th>Vigencia</th></tr></thead><tbody><?php foreach ($costos_historicos as $fila): ?><tr><td><?= htmlspecialchars($fila['usuario_nombre']) ?></td><td><?= htmlspecialchars($fila['moneda']) ?> <?= number_format((float) $fila['costo_hora'], 2, ',', '.') ?></td><td><?= date('d/m/Y', strtotime($fila['vigente_desde'])) ?> — <?= $fila['vigente_hasta'] ? date('d/m/Y', strtotime($fila['vigente_hasta'])) : 'Actual' ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
</body>
</html>
