<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<?php if ($modal): ?><link rel="stylesheet" href="assets/css/contrato-tarea-modal-document.css?v=<?= (int) (@filemtime(dirname(__DIR__, 2) . '/assets/css/contrato-tarea-modal-document.css') ?: 1) ?>"><?php endif; ?>
<body id="page-top" class="<?= $modal ? 'contrato-task-modal-document' : '' ?>">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4 contrato-task-page-heading">
                    <div><h1 class="h3 mb-1 text-gray-800"><i class="fas fa-chart-line text-primary"></i> Control económico del contrato</h1><?php if ($contrato): ?><p class="text-muted mb-0"><?= htmlspecialchars($contrato['numero_contrato']) ?> — <?= htmlspecialchars($contrato['cliente_nombre']) ?></p><?php endif; ?></div>
                    <?php if ($contrato): ?><a href="<?= ContratoRoutes::detalle((int) $contrato['id']) ?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Volver al contrato</a><?php endif; ?>
                </div>

                <?php if (!$schema_disponible): ?>
                <div class="alert alert-warning"><strong>Migración pendiente.</strong> Ejecute <code>sql/control_economico_contratos.sql</code>.</div>
                <?php else: ?>
                    <?php if ($mensaje === 'configuracion_guardada'): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> Configuración económica actualizada.</div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

                    <form method="post" id="formConfigurarRentabilidad">
                        <input type="hidden" name="id" value="<?= (int) $contrato_id ?>">
                        <?php if ($modal): ?><input type="hidden" name="modal" value="1"><?php endif; ?>
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Presupuesto de horas por cargo</h6></div>
                            <div class="card-body table-responsive">
                                <p class="text-muted">La suma de las horas por cargo actualizará las horas presupuestadas totales del contrato.</p>
                                <table class="table table-bordered">
                                    <thead><tr><th>Cargo</th><th>Horas presupuestadas</th><th>Costo general vigente</th><th>Costo acordado</th><th>Moneda</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($cargos as $cargo): $actual = $presupuesto_por_cargo[(int) $cargo['id']] ?? null; ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($cargo['nombre']) ?></strong></td>
                                        <td><input type="number" min="0" step="0.25" class="form-control" name="horas[<?= (int) $cargo['id'] ?>]" value="<?= htmlspecialchars((string) ($actual['horas_presupuestadas'] ?? '0')) ?>"></td>
                                        <td><?= $cargo['tarifa_vigente'] !== null ? htmlspecialchars($cargo['tarifa_moneda']) . ' ' . number_format((float) $cargo['tarifa_vigente'], 2, ',', '.') : '<span class="text-muted">Sin tarifa</span>' ?></td>
                                        <td><input type="number" min="0" step="0.01" class="form-control" name="tarifas[<?= (int) $cargo['id'] ?>]" value="<?= htmlspecialchars((string) ($actual['tarifa_venta_hora'] ?? $cargo['tarifa_vigente'] ?? '')) ?>"></td>
                                        <td><select class="form-control" name="monedas[<?= (int) $cargo['id'] ?>]"><?php $monedaActual = $actual['moneda'] ?? $contrato['moneda']; ?><option <?= $monedaActual === 'PYG' ? 'selected' : '' ?>>PYG</option><option <?= $monedaActual === 'USD' ? 'selected' : '' ?>>USD</option></select></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div
                                    id="alertaDistribucionHoras"
                                    class="alert mb-0"
                                    data-horas-contrato="<?= htmlspecialchars((string) ((float) ($contrato['horas_estimadas'] ?? 0))) ?>"
                                    role="status"
                                    aria-live="polite"
                                >
                                    <i class="fas fa-calculator mr-1"></i>
                                    <span id="resumenDistribucionHoras"></span>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Cargo contractual del equipo</h6></div>
                            <div class="card-body table-responsive">
                                <p class="text-muted">Este cargo determina qué bolsa de horas consume cada actividad nueva. Cuando el contrato todavía no tiene una configuración propia, se preselecciona el cargo profesional actual del usuario. Al guardar por primera vez, también se fija el cargo en las actividades anteriores que todavía no tengan clasificación.</p>
                                <table class="table table-bordered"><thead><tr><th>Usuario</th><th>Cargo en este contrato</th></tr></thead><tbody>
                                <?php foreach ($equipo as $miembro): ?>
                                    <?php $miembro_id = (int) $miembro['id']; ?>
                                    <tr>
                                        <td><?= htmlspecialchars($miembro['name']) ?><br><small class="text-muted"><?= htmlspecialchars($miembro['email']) ?></small></td>
                                        <td>
                                            <select class="form-control" name="equipo_cargo[<?= $miembro_id ?>]">
                                                <option value="">Sin definir</option>
                                                <?php foreach ($cargos as $cargo): ?>
                                                    <option value="<?= (int) $cargo['id'] ?>" <?= ($cargo_por_usuario[$miembro_id] ?? 0) === (int) $cargo['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cargo['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if (!empty($cargo_sugerido_por_usuario[$miembro_id])): ?>
                                                <small class="text-info"><i class="fas fa-magic mr-1"></i>Preseleccionado desde el cargo profesional: <?= htmlspecialchars((string) $miembro['cargo_profesional_nombre']) ?>.</small>
                                            <?php elseif (!empty($cargo_guardado_por_usuario[$miembro_id])): ?>
                                                <small class="text-muted"><i class="fas fa-lock mr-1"></i>Configuración específica guardada para este contrato.</small>
                                            <?php elseif (empty($miembro['cargo_profesional_id'])): ?>
                                                <small class="text-muted">El usuario todavía no tiene un cargo profesional asignado.</small>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody></table>
                                <?php if (!$modal): ?>
                                <button type="submit" class="btn btn-primary" data-submit-rentabilidad><i class="fas fa-save"></i> Guardar configuración</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Consumo por cargo</h6></div>
                        <div class="card-body table-responsive"><table class="table table-bordered"><thead><tr><th>Cargo</th><th>Presupuestadas</th><th>Reales</th><th>Disponible / exceso</th><th>Uso</th><th>Valor presupuestado</th></tr></thead><tbody>
                        <?php if (empty($resumen['por_cargo'])): ?><tr><td colspan="6" class="text-center text-muted">Todavía no se definió un presupuesto por cargo.</td></tr><?php endif; ?>
                        <?php foreach ($resumen['por_cargo'] as $fila): ?><tr><td><?= htmlspecialchars($fila['cargo_nombre']) ?></td><td><?= number_format($fila['horas_presupuestadas'], 2, ',', '.') ?> h</td><td><?= number_format($fila['horas_reales'], 2, ',', '.') ?> h</td><td class="<?= $fila['disponibles'] < 0 ? 'text-danger font-weight-bold' : 'text-success' ?>"><?= number_format($fila['disponibles'], 2, ',', '.') ?> h</td><td><?= $fila['uso'] !== null ? number_format($fila['uso'], 1, ',', '.') . '%' : '—' ?></td><td><?= $fila['valor_presupuestado_pyg'] !== null ? '₲ ' . number_format($fila['valor_presupuestado_pyg'], 0, ',', '.') : '—' ?></td></tr><?php endforeach; ?>
                        </tbody></table></div>
                    </div>

                    <div class="row">
                        <div class="col-md-3"><div class="card border-left-primary shadow mb-4"><div class="card-body"><div class="text-xs font-weight-bold text-primary text-uppercase">Ingreso comparable</div><div class="h5 mb-0">₲ <?= number_format($resumen['ingreso_pyg'], 0, ',', '.') ?></div></div></div></div>
                        <div class="col-md-3"><div class="card border-left-danger shadow mb-4"><div class="card-body"><div class="text-xs font-weight-bold text-danger text-uppercase">Costo laboral conocido</div><div class="h5 mb-0">₲ <?= number_format($resumen['costo_pyg'], 0, ',', '.') ?></div></div></div></div>
                        <div class="col-md-3"><div class="card border-left-success shadow mb-4"><div class="card-body"><div class="text-xs font-weight-bold text-success text-uppercase">Margen estimado</div><div class="h5 mb-0">₲ <?= number_format($resumen['margen_pyg'], 0, ',', '.') ?></div></div></div></div>
                        <div class="col-md-3"><div class="card border-left-info shadow mb-4"><div class="card-body"><div class="text-xs font-weight-bold text-info text-uppercase">Margen</div><div class="h5 mb-0"><?= $resumen['margen_porcentaje'] !== null ? number_format($resumen['margen_porcentaje'], 1, ',', '.') . '%' : '—' ?></div></div></div></div>
                    </div>
                    <?php if ($resumen['valor_tarifas_pyg'] > 0): ?><div class="alert alert-light border"><strong>Valor calculado por tarifas:</strong> ₲ <?= number_format($resumen['valor_tarifas_pyg'], 0, ',', '.') ?> · <strong>Diferencia frente al valor contratado:</strong> <span class="<?= $resumen['diferencia_valor_tarifas_pyg'] < 0 ? 'text-danger' : 'text-success' ?>">₲ <?= number_format($resumen['diferencia_valor_tarifas_pyg'], 0, ',', '.') ?></span><br><small class="text-muted">Los importes en USD se convierten usando el tipo de cambio guardado en el contrato.</small></div><?php endif; ?>
                    <?php if ($resumen['horas_sin_costo'] > 0 || $resumen['horas_sin_cargo'] > 0): ?><div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Existen <?= number_format($resumen['horas_sin_costo'], 2, ',', '.') ?> h sin costo y <?= number_format($resumen['horas_sin_cargo'], 2, ',', '.') ?> h sin cargo. El margen es provisional.</div><?php endif; ?>

                    <div class="card shadow mb-4 border-left-danger">
                        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-danger">Detalle confidencial por usuario</h6></div>
                        <div class="card-body table-responsive"><table class="table table-bordered"><thead><tr><th>Usuario</th><th>Cargo</th><th>Actividades</th><th>Horas</th><th>Costo conocido</th><th>Horas sin costo</th></tr></thead><tbody><?php foreach ($resumen['por_usuario'] as $fila): ?><tr><td><?= htmlspecialchars($fila['usuario_nombre']) ?></td><td><?= htmlspecialchars($fila['cargo_nombre']) ?></td><td><?= (int) $fila['actividades'] ?></td><td><?= number_format($fila['horas'], 2, ',', '.') ?> h</td><td>₲ <?= number_format($fila['costo_pyg'], 0, ',', '.') ?></td><td><?= number_format($fila['horas_sin_costo'], 2, ',', '.') ?> h</td></tr><?php endforeach; ?></tbody></table></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
<script>
(function () {
    var alerta = document.getElementById('alertaDistribucionHoras');
    var resumen = document.getElementById('resumenDistribucionHoras');
    var campos = Array.prototype.slice.call(document.querySelectorAll('input[name^="horas["]'));
    if (!alerta || !resumen || !campos.length) return;

    var horasContrato = Number(alerta.getAttribute('data-horas-contrato') || 0);
    var formato = new Intl.NumberFormat('es-PY', { minimumFractionDigits: 1, maximumFractionDigits: 2 });

    function actualizarAdvertencia() {
        var distribuidas = campos.reduce(function (total, campo) {
            var valor = Number(String(campo.value || '0').replace(',', '.'));
            return total + (Number.isFinite(valor) ? valor : 0);
        }, 0);
        var diferencia = Math.round((distribuidas - horasContrato) * 100) / 100;
        var coincide = Math.abs(diferencia) < 0.01;

        alerta.classList.remove('alert-success', 'alert-warning');
        alerta.classList.add(coincide ? 'alert-success' : 'alert-warning');
        if (coincide) {
            resumen.innerHTML = '<strong>Distribución completa:</strong> ' + formato.format(distribuidas)
                + ' h distribuidas, coinciden con las ' + formato.format(horasContrato) + ' h del contrato.';
            return;
        }

        var detalle = diferencia < 0
            ? 'Faltan distribuir ' + formato.format(Math.abs(diferencia)) + ' h.'
            : 'La distribución supera el contrato en ' + formato.format(diferencia) + ' h.';
        resumen.innerHTML = '<strong>Revisá la distribución:</strong> ' + formato.format(distribuidas)
            + ' h distribuidas de ' + formato.format(horasContrato) + ' h. ' + detalle
            + ' Podés guardar si se trata de una replanificación intencional.';
    }

    campos.forEach(function (campo) { campo.addEventListener('input', actualizarAdvertencia); });
    actualizarAdvertencia();
}());
</script>
<script>
(function () {
    var formulario = document.getElementById('formConfigurarRentabilidad');
    if (!formulario) return;
    formulario.addEventListener('submit', function () {
        formulario.querySelectorAll('[data-submit-rentabilidad]').forEach(function (boton) {
            boton.disabled = true;
            boton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Guardando…';
        });
    });
}());
</script>
</body>
</html>
