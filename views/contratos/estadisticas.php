<?php include 'components/head.php'; ?>
<link rel="stylesheet" href="css/contratos-moneda.css">
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-chart-bar"></i> Estadísticas de Contratos
                        </h1>
                    </div>
                    <div>
                        <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Dashboard
                        </a>
                        <a href="<?= ContratoRoutes::nuevo() ?>" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nuevo Contrato
                        </a>
                    </div>
                </div>

                <!-- Resumen General -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-chart-pie"></i> Resumen General por Moneda
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="text-center p-3 border-right">
                                            <h4 class="text-success">₲ Guaraníes (PYG)</h4>
                                            <div class="row text-center">
                                                <div class="col-4">
                                                    <h3 class="text-success"><?= number_format($stats_pyg['total_contratos']) ?></h3>
                                                    <small class="text-muted">Total Contratos</small>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="text-success">₲<?= number_format($stats_pyg['valor_total'], 0, ',', '.') ?></h3>
                                                    <small class="text-muted">Valor Total</small>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="text-success">₲<?= number_format($stats_pyg['valor_promedio'], 0, ',', '.') ?></h3>
                                                    <small class="text-muted">Valor Promedio</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-center p-3">
                                            <h4 class="text-info">$ Dólares (USD)</h4>
                                            <div class="row text-center">
                                                <div class="col-4">
                                                    <h3 class="text-info"><?= number_format($stats_usd['total_contratos']) ?></h3>
                                                    <small class="text-muted">Total Contratos</small>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="text-info">$<?= number_format($stats_usd['valor_total'], 2, ',', '.') ?></h3>
                                                    <small class="text-muted">Valor Total</small>
                                                </div>
                                                <div class="col-4">
                                                    <h3 class="text-info">$<?= number_format($stats_usd['valor_promedio'], 2, ',', '.') ?></h3>
                                                    <small class="text-muted">Valor Promedio</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estados por Moneda -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-success">
                                    <i class="fas fa-chart-line"></i> Estados - Contratos en PYG
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-success"><?= $stats_pyg['vigentes'] ?></h5>
                                            <small class="text-muted">Vigentes</small>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-primary"><?= $stats_pyg['finalizados'] ?></h5>
                                            <small class="text-muted">Finalizados</small>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-danger"><?= $stats_pyg['vencidos'] ?></h5>
                                            <small class="text-muted">Vencidos</small>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-dark"><?= $stats_pyg['cancelados'] ?></h5>
                                            <small class="text-muted">Cancelados</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-info">
                                    <i class="fas fa-chart-line"></i> Estados - Contratos en USD
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-success"><?= $stats_usd['vigentes'] ?></h5>
                                            <small class="text-muted">Vigentes</small>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-primary"><?= $stats_usd['finalizados'] ?></h5>
                                            <small class="text-muted">Finalizados</small>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-danger"><?= $stats_usd['vencidos'] ?></h5>
                                            <small class="text-muted">Vencidos</small>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="border rounded p-2">
                                            <h5 class="text-dark"><?= $stats_usd['cancelados'] ?></h5>
                                            <small class="text-muted">Cancelados</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Clientes -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-success">
                                    <i class="fas fa-trophy"></i> Top 5 Clientes - PYG
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (empty($top_clientes_pyg)): ?>
                                    <p class="text-muted text-center">No hay contratos en PYG</p>
                                <?php else: ?>
                                    <?php foreach ($top_clientes_pyg as $index => $cliente): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="badge badge-success mr-2">#<?= $index + 1 ?></span>
                                                <strong><?= htmlentities($cliente['cliente']) ?></strong>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-success">₲<?= number_format($cliente['valor_total'], 0, ',', '.') ?></div>
                                                <small class="text-muted"><?= $cliente['total_contratos'] ?> contratos</small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-info">
                                    <i class="fas fa-trophy"></i> Top 5 Clientes - USD
                                </h6>
                            </div>
                            <div class="card-body">
                                <?php if (empty($top_clientes_usd)): ?>
                                    <p class="text-muted text-center">No hay contratos en USD</p>
                                <?php else: ?>
                                    <?php foreach ($top_clientes_usd as $index => $cliente): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="badge badge-info mr-2">#<?= $index + 1 ?></span>
                                                <strong><?= htmlentities($cliente['cliente']) ?></strong>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-info">$<?= number_format($cliente['valor_total'], 2, ',', '.') ?></div>
                                                <small class="text-muted"><?= $cliente['total_contratos'] ?> contratos</small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas por Ejercicio -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    <i class="fas fa-calendar-alt"></i> Evolución por Ejercicio/Año
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Ejercicio</th>
                                                <th>Moneda</th>
                                                <th>Total Contratos</th>
                                                <th>Valor Total</th>
                                                <th>Valor Promedio</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($stats_por_ejercicio as $stat): ?>
                                                <tr class="<?= $stat['moneda'] === 'PYG' ? 'table-success' : 'table-info' ?>">
                                                    <td><strong><?= $stat['ejercicio_anio'] ?></strong></td>
                                                    <td>
                                                        <?php if ($stat['moneda'] === 'PYG'): ?>
                                                            <span class="badge badge-success">₲ PYG</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-info">$ USD</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= number_format($stat['total_contratos']) ?></td>
                                                    <td>
                                                        <?php if ($stat['moneda'] === 'PYG'): ?>
                                                            ₲<?= number_format($stat['valor_total'], 0, ',', '.') ?>
                                                        <?php else: ?>
                                                            $<?= number_format($stat['valor_total'], 2, ',', '.') ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($stat['moneda'] === 'PYG'): ?>
                                                            ₲<?= number_format($stat['valor_total'] / $stat['total_contratos'], 0, ',', '.') ?>
                                                        <?php else: ?>
                                                            $<?= number_format($stat['valor_total'] / $stat['total_contratos'], 2, ',', '.') ?>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>
</body>
</html>
