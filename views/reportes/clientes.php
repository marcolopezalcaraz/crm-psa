<?php include 'components/head.php'; ?>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include 'components/sidebar-dynamic.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <?php if (!empty($mensaje_error)): ?>
                        <div class="alert alert-warning"><?= htmlspecialchars($mensaje_error) ?> Se muestran los filtros predeterminados.</div>
                    <?php endif; ?>

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Reporte de Clientes - Horas y Actividades</h1>
                        <a href="<?= htmlspecialchars(defined('CRM_FRONT_CONTROLLER') && CRM_FRONT_CONTROLLER ? '/' : SidebarNavigation::dashboardForRole((string)$user_role), ENT_QUOTES, 'UTF-8') ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver al Dashboard
                        </a>
                    </div>

                    <!-- Filtros -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="<?= htmlspecialchars(ClienteRoutes::reporte(), ENT_QUOTES, 'UTF-8') ?>" class="row">
                                <div class="col-md-2">
                                    <label for="fecha_desde">Fecha Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= htmlentities($fecha_desde) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label for="fecha_hasta">Fecha Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= htmlentities($fecha_hasta) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label for="cliente_id">Cliente</label>
                                    <select name="cliente_id" id="cliente_id" class="form-control">
                                        <option value="">Todos los clientes</option>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <option value="<?= $cliente['id'] ?>" <?= $cliente_id == $cliente['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($cliente['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="usuario_id">Usuario</label>
                                    <select name="usuario_id" id="usuario_id" class="form-control">
                                        <option value="">Todos los usuarios</option>
                                        <?php foreach ($usuarios as $usuario): ?>
                                            <option value="<?= $usuario['id'] ?>" <?= $usuario_id == $usuario['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($usuario['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="departamento_id">Departamento</label>
                                    <select name="departamento_id" id="departamento_id" class="form-control">
                                        <option value="">Todos los departamentos</option>
                                        <?php foreach ($departamentos as $departamento): ?>
                                            <option value="<?= $departamento['id'] ?>" <?= $departamento_id == $departamento['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($departamento['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Filtrar
                                        </button>
                                        <a href="<?= htmlspecialchars(ClienteRoutes::reporte(), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Limpiar
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Métricas Generales -->
                    <div class="row">
                        <!-- Total Horas Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Horas del Período</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= $total_horas_sistema ?>h
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Actividades Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Actividades</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= $total_actividades_sistema ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Clientes Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Clientes con Actividad</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= count($resumen_clientes) ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Promedio Horas Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Promedio Horas/Cliente</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= count($resumen_clientes) > 0 ? round($total_horas_sistema / count($resumen_clientes), 1) : 0 ?>h
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gráficos -->
                    <div class="row">
                        <!-- Top 10 Clientes por Horas -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Top 10 Clientes por Horas</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="topClientesChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Distribución por Departamento -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Distribución de Horas por Departamento</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="departamentosChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Resumen -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Resumen de Clientes</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="resumenTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Cliente</th>
                                            <th>RUC</th>
                                            <th>Estado</th>
                                            <th>Total Horas</th>
                                            <th>Total Actividades</th>
                                            <th>Usuarios Involucrados</th>
                                            <th>Última Actividad</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($resumen_clientes as $cliente): ?>
                                            <tr>
                                                <td>
                                                    <strong><?= htmlentities($cliente['cliente_nombre']) ?></strong>
                                                </td>
                                                <td><?= htmlentities($cliente['ruc']) ?></td>
                                                <td>
                                                    <?php if ($cliente['estado'] == 'Activo'): ?>
                                                        <span class="badge badge-success">Activo</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-secondary">Inactivo</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <strong><?= $cliente['total_horas'] ?>h <?= $cliente['total_minutos'] ?>m</strong>
                                                </td>
                                                <td>
                                                    <span class="badge badge-info"><?= $cliente['total_actividades'] ?></span>
                                                </td>
                                                <td><?= $cliente['usuarios_involucrados'] ?></td>
                                                <td>
                                                    <?php if ($cliente['ultima_actividad']): ?>
                                                        <?= date('d/m/Y', strtotime($cliente['ultima_actividad'])) ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-info ver-detalle-cliente" 
                                                            data-cliente-id="<?= $cliente['cliente_id'] ?>"
                                                            data-cliente-nombre="<?= htmlentities($cliente['cliente_nombre']) ?>">
                                                        <i class="fas fa-eye"></i> Ver Detalle
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include 'components/footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Modal para Detalle del Cliente -->
    <div class="modal fade" id="detalleClienteModal" tabindex="-1" role="dialog" aria-labelledby="detalleClienteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detalleClienteModalLabel">Detalle del Cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="detalleClienteContent">
                    <!-- El contenido se cargará dinámicamente -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>

    <script id="clientesReporteDatos" type="application/json"><?= json_encode([
        'topLabels'=>array_column($top_clientes_grafico,'cliente'),
        'topHoras'=>array_map('floatval',array_column($top_clientes_grafico,'horas')),
        'departamentoLabels'=>array_column($distribucion_departamentos,'departamento'),
        'departamentoHoras'=>array_map('floatval',array_column($distribucion_departamentos,'horas')),
        'fechaDesde'=>$fecha_desde,
        'fechaHasta'=>$fecha_hasta,
        'detalleUrl'=>ClienteRoutes::detalleReporte(),
    ], JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) ?></script>
    <script src="assets/js/clientes-reporte.js"></script>

</body>
</html>
