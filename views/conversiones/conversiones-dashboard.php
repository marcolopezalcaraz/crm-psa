<?php include 'components/head.php';
?>

<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Conversiones de Prospectos a Clientes</h1>
                    </div>

                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i>
                        Este es un historial autom&aacute;tico e inmutable. Cada registro se genera al convertir en cliente una oportunidad ganada de un prospecto.
                    </div>

                    <!-- Mensajes de éxito y error -->
                    <?php if (isset($_GET['mensaje'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> 
                            <?php 
                            $mensaje = $_GET['mensaje'];
                            if ($mensaje === 'conversion_agregada') {
                                echo 'Conversión agregada exitosamente.';
                            } elseif ($mensaje === 'conversion_actualizada') {
                                echo 'Conversión actualizada exitosamente.';
                            } elseif ($mensaje === 'conversion_eliminada') {
                                $nombre = $_GET['nombre'] ?? 'Conversión';
                                echo 'Conversión "' . htmlspecialchars($nombre) . '" eliminada exitosamente.';
                            }
                            ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> Error: <?php echo htmlspecialchars($_GET['error']); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error_message); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Estadísticas Rápidas -->
                    <div class="row">
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Conversiones</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= count($conversiones ?? []) ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Conversiones Este Mes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= (int)($conversionMetricas['mes']??0) ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Contratos en PYG -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Contratos PYG</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₲<?= number_format($valor_contratos_pyg, 0, ',', '.') ?></div>
                                            <div class="text-xs text-muted mb-1"><?= number_format($cantidad_contratos_pyg) ?> contratos</div>
                                            <small class="text-muted">Guaraníes</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-coins fa-2x text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Contratos en USD -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Contratos USD</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">$<?= number_format($valor_contratos_usd, 2, ',', '.') ?></div>
                                            <div class="text-xs text-muted mb-1"><?= number_format($cantidad_contratos_usd) ?> contratos</div>
                                            <small class="text-muted">Dólares</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-info"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Total de Contratos (convertido a PYG) -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Valor Total</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₲<?= number_format($valor_contratos_total, 0, ',', '.') ?></div>
                                            <div class="text-xs text-muted mb-1">PYG + USD convertido</div>
                                            <small class="text-muted">Total en Guaraníes</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calculator fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Tasa de Conversión</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= number_format((float)($conversionMetricas['tasa']??0),1) ?>%
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Conversiones -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Historial de Conversiones</h6>
                        </div>
                        <div class="card-body">
                            <?php if (isset($conversiones) && !empty($conversiones)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Tipo</th>
                                                <th>Prospecto</th>
                                                <th>Cliente</th>
                                                <th>Oportunidad</th>
                                                <th>Responsable</th>
                                                <th>Fecha Conversión</th>
                                                <th>Valor</th>
                                                <th>Registro</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($conversiones as $row): ?>
                                            <tr>
                                                <td><?= $row['id'] ?></td>
                                                <td>
                                                    <?php if (($row['tipo_conversion'] ?? 'prospecto') === 'prospecto'): ?>
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-user-plus"></i> Prospecto
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge badge-info">
                                                            <i class="fas fa-user-check"></i> Cliente
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($row['prospecto_nombre'] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($row['cliente_nombre'] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($row['oportunidad_nombre'] ?? 'N/A') ?></td>
                                                <td><?= htmlspecialchars($row['responsable_nombre'] ?? 'N/A') ?></td>
                                                <td><?= date('d/m/Y', strtotime($row['fecha_conversion'])) ?></td>
                                                <td>G<?= number_format($row['valor_oportunidad'] ?? 0, 0, '', '.') ?></td>
                                                <td><span class="badge badge-secondary"><i class="fas fa-lock"></i> Autom&aacute;tico</span></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-exchange-alt fa-3x text-gray-300 mb-3"></i>
                                    <h5 class="text-gray-500">No hay conversiones registradas</h5>
                                    <p class="text-gray-400">Las conversiones aparecer&aacute;n aqu&iacute; al cerrar oportunidades de prospectos como ganadas.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>

    <?php include 'components/scripts.php'; ?>

    <script src="assets/js/conversiones-dashboard.js"></script>
</body>
</html> 
