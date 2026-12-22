<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<link href="assets/css/sasyf.css" rel="stylesheet">
<body id="page-top">
<?php
$esc = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$fecha = static fn ($value): string => $value ? date('d/m/Y', strtotime((string) $value)) : '—';
$importe = static fn ($value): string => number_format((float) $value, 2, ',', '.');
$importesPorMoneda = static function (array $values) use ($importe): string {
    if (!$values) {
        return '—';
    }
    $parts = [];
    foreach ($values as $currency => $value) {
        $parts[] = $currency . ' ' . $importe($value);
    }
    return implode(' · ', $parts);
};
?>
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid pb-4">
                <div class="sasyf-hero mb-4">
                    <div>
                        <div class="sasyf-kicker"><i class="fas fa-link mr-1"></i> Integración externa</div>
                        <h1 class="h3 mb-1">SASYF</h1>
                        <p class="mb-0">Consulta de clientes, contratos, planes de pago y facturación.</p>
                    </div>
                    <div class="sasyf-statuses">
                        <?php if (defined('SASYF_EVALUATION_MODE') && SASYF_EVALUATION_MODE): ?>
                        <span class="badge sasyf-evaluation-badge"><i class="fas fa-flask mr-1"></i> En evaluación</span>
                        <?php endif; ?>
                        <span class="badge badge-light sasyf-read-badge"><i class="fas fa-lock mr-1"></i> Solo lectura</span>
                    </div>
                </div>

                <?php if (defined('SASYF_EVALUATION_MODE') && SASYF_EVALUATION_MODE): ?>
                <div class="alert sasyf-evaluation-alert">
                    <i class="fas fa-info-circle mr-1"></i>
                    <strong>Funcionalidad en evaluación.</strong> Está habilitada temporalmente para validar su utilidad antes de su aprobación definitiva.
                </div>
                <?php endif; ?>

                <?php if ($resumen): ?>
                <div class="alert alert-info border-left-info">
                    <i class="fas fa-database mr-1"></i>
                    Base: <?= $esc($resumen['database_name'] ?? '') ?>
                    · SQL Anywhere <?= $esc($resumen['server_version'] ?? '') ?>
                    · Verificado: <?= $esc(date('d/m/Y H:i', strtotime((string) ($resumen['checked_at'] ?? 'now')))) ?>
                </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-triangle mr-1"></i><?= $esc($error) ?></div>
                <?php endif; ?>

                <?php if ($resumen): ?>
                <div class="row mb-2">
                    <?php
                    $metricas = [
                        ['Clientes', $resumen['clientes'] ?? 0, 'fa-users', 'primary'],
                        ['Contratos activos', $resumen['contratos_activos'] ?? 0, 'fa-file-contract', 'info'],
                        ['Cuotas activas', $resumen['cuotas_activas'] ?? 0, 'fa-calendar-check', 'warning'],
                        ['Ventas activas', $resumen['ventas_activas'] ?? 0, 'fa-file-invoice-dollar', 'success'],
                    ];
                    foreach ($metricas as [$etiqueta, $valor, $icono, $color]): ?>
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card shadow-sm h-100 border-left-<?= $esc($color) ?>">
                            <div class="card-body py-3 d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-xs font-weight-bold text-<?= $esc($color) ?> text-uppercase mb-1"><?= $esc($etiqueta) ?></div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format((float) $valor, 0, ',', '.') ?></div>
                                </div>
                                <i class="fas <?= $esc($icono) ?> fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-search mr-1"></i> Buscar cliente en SASYF</h6></div>
                    <div class="card-body">
                        <form method="get" action="<?= $esc(SasyfRoutes::dashboard()) ?>" class="form-row align-items-end">
                            <div class="form-group col-lg-9 mb-lg-0">
                                <label for="sasyfQuery">Razón social o RUC</label>
                                <input type="search" class="form-control" id="sasyfQuery" name="q" minlength="2" maxlength="120" value="<?= $esc($termino) ?>" placeholder="Ej.: ACOMAR o 80012345" required>
                            </div>
                            <div class="form-group col-lg-3 mb-0"><button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search mr-1"></i> Consultar</button></div>
                        </form>
                    </div>
                </div>

                <?php if ($termino !== '' && !$error): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Resultados para “<?= $esc($termino) ?>”</h6></div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="thead-light"><tr><th>Cliente</th><th>RUC</th><th>Estado</th><th>Contratos activos</th><th class="text-center">Acción</th></tr></thead>
                            <tbody>
                            <?php if (!$clientes): ?><tr><td colspan="5" class="text-center text-muted py-4">No se encontraron clientes.</td></tr><?php endif; ?>
                            <?php foreach ($clientes as $fila): ?>
                                <tr>
                                    <td><?= $esc($fila['nombre']) ?></td>
                                    <td><?= $esc($fila['ruc']) ?></td>
                                    <td><span class="badge badge-<?= ($fila['estado'] ?? '') === 'A' ? 'success' : 'secondary' ?>"><?= ($fila['estado'] ?? '') === 'A' ? 'Activo' : 'Inactivo' ?></span></td>
                                    <td><?= number_format((int) ($fila['contratos_activos'] ?? 0), 0, ',', '.') ?></td>
                                    <td class="text-center"><a class="btn btn-sm btn-info" href="<?= $esc(SasyfRoutes::dashboard(['persona' => (int) $fila['persona'], 'q' => $termino])) ?>"><i class="fas fa-folder-open mr-1"></i> Consultar</a></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($cliente): ?>
                <div class="card shadow mb-4 border-left-primary">
                    <div class="card-body d-md-flex justify-content-between align-items-center">
                        <div><small class="text-muted">Cliente seleccionado</small><h5 class="font-weight-bold mb-1"><?= $esc($cliente['nombre']) ?></h5><span>RUC <?= $esc($cliente['ruc']) ?></span></div>
                        <?php if (!empty($cliente['mail_factura'])): ?><div class="text-muted mt-2 mt-md-0"><i class="fas fa-envelope mr-1"></i><?= $esc($cliente['mail_factura']) ?></div><?php endif; ?>
                    </div>
                </div>

                <?php
                $panelResumen = $panel_cliente['summary'] ?? [];
                $panelGraficos = $panel_cliente['charts'] ?? [];
                $proximoVencimiento = $panelResumen['next_due'] ?? null;
                ?>
                <section class="sasyf-executive mb-4" aria-labelledby="sasyfExecutiveTitle">
                    <div class="sasyf-section-heading">
                        <div>
                            <span class="sasyf-section-kicker">Lectura ejecutiva</span>
                            <h2 id="sasyfExecutiveTitle" class="h5 mb-1">Resumen financiero del cliente</h2>
                            <p class="mb-0 text-muted">Contratos, compromisos y facturación presentados en una sola vista.</p>
                        </div>
                        <?php if (!empty($panelGraficos['currencies'])): ?>
                        <div class="sasyf-currency-control">
                            <label for="sasyfCurrency">Moneda de los gráficos</label>
                            <select id="sasyfCurrency" class="custom-select custom-select-sm">
                                <?php foreach ($panelGraficos['currencies'] as $currency): ?>
                                <option value="<?= $esc($currency) ?>"><?= $esc($currency) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="row sasyf-client-kpis">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="sasyf-kpi sasyf-kpi-primary">
                                <div><span>Contratos activos</span><strong><?= number_format((int) ($panelResumen['active_contracts'] ?? 0), 0, ',', '.') ?></strong><small>de <?= number_format((int) ($panelResumen['total_contracts'] ?? 0), 0, ',', '.') ?> contratos encontrados</small></div>
                                <i class="fas fa-file-contract"></i>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="sasyf-kpi sasyf-kpi-cyan">
                                <div><span>Valor contratado</span><strong class="sasyf-kpi-money"><?= $esc($importesPorMoneda($panelResumen['totals'] ?? [])) ?></strong><small>Separado por moneda</small></div>
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="sasyf-kpi sasyf-kpi-purple">
                                <div><span>Saldo contractual</span><strong class="sasyf-kpi-money"><?= $esc($importesPorMoneda($panelResumen['balances'] ?? [])) ?></strong><small><?= number_format((int) ($panelResumen['pending_installments'] ?? 0), 0, ',', '.') ?> cuotas con saldo</small></div>
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="sasyf-kpi sasyf-kpi-orange">
                                <div><span>Próximo vencimiento</span>
                                    <?php if ($proximoVencimiento): ?>
                                    <strong><?= $esc($fecha($proximoVencimiento['date'])) ?></strong>
                                    <small><?= $esc($proximoVencimiento['currency']) ?> <?= $esc($importe($proximoVencimiento['balance'])) ?> pendiente · contrato #<?= (int) $proximoVencimiento['contract'] ?></small>
                                    <?php else: ?>
                                    <strong>Sin pendientes</strong><small>No hay vencimientos futuros con saldo</small>
                                    <?php endif; ?>
                                </div>
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-8 mb-4">
                            <div class="card shadow-sm h-100 sasyf-chart-card">
                                <div class="card-header"><div><h3>Calendario financiero</h3><p>Monto previsto y saldo pendiente de las cuotas por mes.</p></div><i class="fas fa-calendar-check"></i></div>
                                <div class="card-body"><div class="sasyf-chart-wrap"><canvas id="sasyfScheduleChart"></canvas><div class="sasyf-chart-empty" data-empty-for="sasyfScheduleChart">No hay cuotas para esta moneda.</div></div></div>
                            </div>
                        </div>
                        <div class="col-xl-4 mb-4">
                            <div class="card shadow-sm h-100 sasyf-chart-card">
                                <div class="card-header"><div><h3>Estado de cuotas</h3><p>Lectura calculada según vencimiento y saldo.</p></div><i class="fas fa-chart-pie"></i></div>
                                <div class="card-body"><div class="sasyf-chart-wrap"><canvas id="sasyfInstallmentStatusChart"></canvas><div class="sasyf-chart-empty" data-empty-for="sasyfInstallmentStatusChart">No hay cuotas para esta moneda.</div></div></div>
                            </div>
                        </div>
                        <div class="col-12 mb-4">
                            <div class="card shadow-sm sasyf-chart-card">
                                <div class="card-header"><div><h3>Evolución de facturación</h3><p>Total registrado y saldo de ventas vinculadas por mes.</p></div><i class="fas fa-file-invoice-dollar"></i></div>
                                <div class="card-body"><div class="sasyf-chart-wrap sasyf-chart-wide"><canvas id="sasyfBillingChart"></canvas><div class="sasyf-chart-empty" data-empty-for="sasyfBillingChart">No hay ventas para esta moneda.</div></div></div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm sasyf-insights-card mb-4">
                        <div class="card-header"><h3><i class="fas fa-lightbulb mr-2"></i>Información destacada</h3><span>Lectura automática</span></div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 mb-3 mb-lg-0"><div class="sasyf-insight"><i class="fas fa-briefcase"></i><p>El cliente mantiene <strong><?= number_format((int) ($panelResumen['active_contracts'] ?? 0), 0, ',', '.') ?> contratos activos</strong> de <?= number_format((int) ($panelResumen['total_contracts'] ?? 0), 0, ',', '.') ?> registrados.</p></div></div>
                                <div class="col-lg-4 mb-3 mb-lg-0"><div class="sasyf-insight <?= !empty($panelResumen['overdue_installments']) ? 'is-warning' : '' ?>"><i class="fas fa-exclamation-circle"></i><p><strong><?= number_format((int) ($panelResumen['overdue_installments'] ?? 0), 0, ',', '.') ?> cuotas</strong> presentan saldo y fecha de vencimiento superada. <?= $esc($importesPorMoneda($panelResumen['overdue_balances'] ?? [])) ?>.</p></div></div>
                                <div class="col-lg-4"><div class="sasyf-insight"><i class="fas fa-file-invoice"></i><p>Se encontraron <strong><?= number_format((int) ($panelResumen['sales_count'] ?? 0), 0, ',', '.') ?> ventas</strong>; <?= number_format((int) ($panelResumen['electronic_states'] ?? 0), 0, ',', '.') ?> informan un estado electrónico.</p></div></div>
                            </div>
                            <p class="sasyf-calculation-note"><i class="fas fa-info-circle mr-1"></i> “Vencimiento superado” es una lectura visual calculada con fecha y saldo; no reemplaza el estado contable definido en SASYF.</p>
                        </div>
                    </div>
                </section>

                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-contract mr-1"></i> Detalle de contratos</h6><span class="badge badge-light">Respaldo de la vista ejecutiva</span></div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover table-sm mb-0">
                            <thead class="thead-light"><tr><th>Contrato</th><th>Categoría / Concepto</th><th>Periodo</th><th>Total</th><th>Saldo</th><th>Cuotas</th><th>Ventas</th><th>Estado</th><th></th></tr></thead>
                            <tbody>
                            <?php if (!$contratos): ?><tr><td colspan="9" class="text-center text-muted py-4">El cliente no tiene contratos registrados.</td></tr><?php endif; ?>
                            <?php foreach ($contratos as $fila): ?>
                                <tr class="<?= $pedido_id === (int) $fila['pedido'] ? 'table-info' : '' ?>">
                                    <td><strong>#<?= (int) $fila['pedido'] ?></strong><?php if (!empty($fila['nro_contrato'])): ?><br><small><?= $esc($fila['nro_contrato']) ?></small><?php endif; ?></td>
                                    <td><?= $esc($fila['categoria'] ?: 'Sin categoría') ?><br><small class="text-muted"><?= $esc($fila['concepto_factura']) ?></small></td>
                                    <td><?= $esc($fecha($fila['periodo_inicial'])) ?> — <?= $esc($fecha($fila['periodo_final'])) ?></td>
                                    <td><?= $esc($fila['moneda']) ?> <?= $importe($fila['total']) ?></td>
                                    <td><?= $importe($fila['saldo']) ?></td>
                                    <td><?= (int) $fila['cuotas'] ?></td><td><?= (int) $fila['ventas_activas'] ?></td>
                                    <td><span class="badge badge-<?= ($fila['estado'] ?? '') === 'A' ? 'success' : 'secondary' ?>"><?= ($fila['estado'] ?? '') === 'A' ? 'Activo' : 'Inactivo' ?></span></td>
                                    <td><a class="btn btn-sm btn-outline-primary" href="<?= $esc(SasyfRoutes::dashboard(['persona' => $persona_id, 'pedido' => (int) $fila['pedido'], 'q' => $termino])) ?>">Detalle</a></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card shadow mb-4 sasyf-financial-detail">
                    <div class="card-header py-3 d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-table mr-1"></i> Detalle financiero del cliente</h6>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-none" data-filter-reset><i class="fas fa-times mr-1"></i> Limpiar filtro</button>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light border sasyf-filter-message d-none" role="status" data-filter-message></div>
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#sasyfClientInstallments" role="tab">Cuotas <span class="badge badge-light"><?= count($cuotas_cliente) ?></span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#sasyfClientSales" role="tab">Ventas y facturas <span class="badge badge-light"><?= count($ventas_cliente) ?></span></a></li>
                        </ul>
                        <div class="tab-content pt-3">
                            <div class="tab-pane fade show active" id="sasyfClientInstallments" role="tabpanel">
                                <div class="table-responsive"><table class="table table-bordered table-hover table-sm mb-0" data-financial-table="installments">
                                    <thead class="thead-light"><tr><th>Contrato</th><th>Cuota</th><th>Vencimiento</th><th>Moneda</th><th>Monto</th><th>Saldo</th><th>Lectura</th></tr></thead>
                                    <tbody>
                                    <?php if (!$cuotas_cliente): ?><tr data-empty-row><td colspan="7" class="text-center text-muted py-4">El cliente no tiene cuotas registradas.</td></tr><?php endif; ?>
                                    <?php foreach ($cuotas_cliente as $fila): $estadoCalculado = SasyfClientDashboard::installmentStatus($fila); $mesCuota = !empty($fila['vencimiento']) ? date('Y-m', strtotime((string) $fila['vencimiento'])) : ''; ?>
                                    <tr data-currency="<?= $esc(trim((string) ($fila['moneda'] ?? '')) ?: 'Sin moneda') ?>" data-month="<?= $esc($mesCuota) ?>" data-status="<?= $esc($estadoCalculado) ?>">
                                        <td><a href="<?= $esc(SasyfRoutes::dashboard(['persona' => $persona_id, 'pedido' => (int) $fila['pedido'], 'q' => $termino])) ?>">#<?= (int) $fila['pedido'] ?></a></td><td><?= $esc($fila['cuota']) ?></td><td><?= $esc($fecha($fila['vencimiento'])) ?></td><td><?= $esc($fila['moneda'] ?: '—') ?></td><td><?= $esc($importe($fila['monto'])) ?></td><td><?= $esc($importe($fila['saldo'])) ?></td><td><span class="sasyf-status-pill" data-status-kind="<?= $esc($estadoCalculado) ?>"><?= $esc($estadoCalculado) ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr class="d-none" data-no-filter-results><td colspan="7" class="text-center text-muted py-4">No hay cuotas que coincidan con el filtro del gráfico.</td></tr>
                                    </tbody>
                                </table></div>
                            </div>
                            <div class="tab-pane fade" id="sasyfClientSales" role="tabpanel">
                                <div class="table-responsive"><table class="table table-bordered table-hover table-sm mb-0" data-financial-table="sales">
                                    <thead class="thead-light"><tr><th>Contrato</th><th>Venta</th><th>Fecha</th><th>Documento</th><th>Moneda</th><th>Total</th><th>Saldo</th><th>Estado electrónico</th></tr></thead>
                                    <tbody>
                                    <?php if (!$ventas_cliente): ?><tr data-empty-row><td colspan="8" class="text-center text-muted py-4">El cliente no tiene ventas vinculadas.</td></tr><?php endif; ?>
                                    <?php foreach ($ventas_cliente as $fila): $mesVenta = !empty($fila['fecha']) ? date('Y-m', strtotime((string) $fila['fecha'])) : ''; ?>
                                    <tr data-currency="<?= $esc(trim((string) ($fila['moneda'] ?? '')) ?: 'Sin moneda') ?>" data-month="<?= $esc($mesVenta) ?>">
                                        <td><a href="<?= $esc(SasyfRoutes::dashboard(['persona' => $persona_id, 'pedido' => (int) $fila['pedido'], 'q' => $termino])) ?>">#<?= (int) $fila['pedido'] ?></a></td><td>#<?= (int) $fila['venta'] ?></td><td><?= $esc($fecha($fila['fecha'])) ?></td><td><?= $esc($fila['tipo_factura']) ?> <?= $fila['docto_fisico'] ? $esc($fila['docto_fisico']) : '—' ?></td><td><?= $esc($fila['moneda'] ?: '—') ?></td><td><?= $esc($importe($fila['total'])) ?></td><td><?= $esc($importe($fila['saldo'])) ?></td><td><?= $esc($fila['estado_electronico'] ?: 'No informado') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr class="d-none" data-no-filter-results><td colspan="8" class="text-center text-muted py-4">No hay ventas que coincidan con el filtro del gráfico.</td></tr>
                                    </tbody>
                                </table></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($contrato): ?>
                <div class="sasyf-detail-title mb-3">
                    <div><small>Contrato #<?= (int) $contrato['pedido'] ?></small><h4 class="mb-0"><?= $esc($contrato['categoria'] ?: 'Contrato') ?></h4></div>
                    <span class="badge badge-light"><?= $esc($contrato['moneda']) ?></span>
                </div>
                <div class="row">
                    <div class="col-xl-6 mb-4">
                        <div class="card shadow h-100"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Plan de pago contractual</h6></div><div class="card-body table-responsive">
                            <table class="table table-bordered table-sm mb-0"><thead class="thead-light"><tr><th>Cuota</th><th>Vencimiento</th><th>Monto</th><th>Saldo</th><th>Venta</th><th>Estado</th></tr></thead><tbody>
                            <?php if (!$cuotas): ?><tr><td colspan="6" class="text-center text-muted">Sin cuotas.</td></tr><?php endif; ?>
                            <?php foreach ($cuotas as $fila): ?><tr><td><?= $esc($fila['cuota']) ?></td><td><?= $esc($fecha($fila['vencimiento'])) ?></td><td><?= $importe($fila['monto']) ?></td><td><?= $importe($fila['saldo']) ?></td><td><?= $fila['venta_activa'] ? '#' . (int) $fila['venta_activa'] : '—' ?></td><td><span class="badge badge-<?= ($fila['estado'] ?? '') === 'A' ? 'success' : 'secondary' ?>"><?= ($fila['estado'] ?? '') === 'A' ? 'Activa' : 'Inactiva' ?></span></td></tr><?php endforeach; ?>
                            </tbody></table>
                        </div></div>
                    </div>
                    <div class="col-xl-6 mb-4">
                        <div class="card shadow h-100"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Ventas y facturas vinculadas</h6></div><div class="card-body table-responsive">
                            <table class="table table-bordered table-sm mb-0"><thead class="thead-light"><tr><th>Venta</th><th>Fecha</th><th>Documento</th><th>Total</th><th>Saldo</th><th>Electrónico</th></tr></thead><tbody>
                            <?php if (!$ventas): ?><tr><td colspan="6" class="text-center text-muted">Sin ventas vinculadas.</td></tr><?php endif; ?>
                            <?php foreach ($ventas as $fila): ?><tr><td>#<?= (int) $fila['venta'] ?><br><small>Cuota <?= $esc($fila['item']) ?></small></td><td><?= $esc($fecha($fila['fecha'])) ?></td><td><?= $esc($fila['tipo_factura']) ?> <?= $fila['docto_fisico'] ? $esc($fila['docto_fisico']) : '—' ?></td><td><?= $esc($fila['moneda']) ?> <?= $importe($fila['total']) ?></td><td><?= $importe($fila['saldo']) ?></td><td><?= $esc($fila['estado_electronico'] ?: 'No procesada') ?></td></tr><?php endforeach; ?>
                            </tbody></table>
                        </div></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
<?php if ($cliente): ?>
<script type="application/json" id="sasyfDashboardData"><?= json_encode($panelGraficos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="assets/js/sasyf-dashboard.js"></script>
<?php endif; ?>
</body>
</html>
