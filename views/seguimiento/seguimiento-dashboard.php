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
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-chart-line mr-2"></i>Seguimiento de Clientes
                        </h1>
                        <a href="<?=SeguimientoRoutes::nuevo()?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus mr-2"></i>Nuevo Seguimiento
                        </a>
                    </div>
                    <?php include __DIR__.'/_mensajes.php'; ?>

                    <!-- Estadísticas Rápidas -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Seguimientos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php echo count($seguimientos); ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Seguimientos Este Mes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= (int)($seguimientoMetricas['mes']??0) ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Clientes Activos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= (int)($seguimientoMetricas['clientes_activos']??0) ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pendientes de Seguimiento</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= (int)($seguimientoMetricas['pendientes']??0) ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Seguimientos -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-history mr-2"></i>Historial de Seguimientos
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Cliente</th>
                                            <th>Tipo</th>
                                            <th>Descripción</th>
                                            <th>Fecha</th>
                                            <th>Próximo Contacto</th>
                                            <th>Responsable</th>
                                            <th>Estado</th>
                                            <th>Resultado</th>
                                            <th>Valor Potencial</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($seguimientos as $row): ?>
                                        <tr>
                                            <td><?php echo $row['id']; ?></td>
                                            <td><?php echo htmlspecialchars((string)($row['cliente_nombre'] ?? '')); ?></td>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $row['tipo_seguimiento'] == 'Reunión' ? 'primary' : 
                                                        ($row['tipo_seguimiento'] == 'Llamada' ? 'success' : 
                                                        ($row['tipo_seguimiento'] == 'Email' ? 'info' : 'secondary')); 
                                                ?>">
                                                    <?php echo $row['tipo_seguimiento']; ?>
                                                </span>
                                            </td>
                                            <td><?php $descripcion=(string)($row['descripcion']??'');echo htmlspecialchars(substr($descripcion,0,50)).(strlen($descripcion)>50?'...':''); ?></td>
                                            <td><?php echo date('d/m/Y', strtotime($row['fecha_seguimiento'])); ?></td>
                                            <td><?php echo $row['fecha_proximo_seguimiento'] ? date('d/m/Y', strtotime($row['fecha_proximo_seguimiento'])) : '-'; ?></td>
                                            <td><?php echo htmlspecialchars((string)($row['responsable_nombre'] ?? '')); ?></td>
                                            <td>
                                                <?php $cerrado=SeguimientoService::estaCerrado($row); $vencido=!$cerrado&&!empty($row['fecha_proximo_seguimiento'])&&$row['fecha_proximo_seguimiento']<=date('Y-m-d'); ?>
                                                <span class="badge badge-<?= $row['estado']==='Completado'?'success':($row['estado']==='Cancelado'?'danger':($vencido?'warning':'info')) ?>">
                                                    <?= $vencido?'Vencido':htmlspecialchars((string)$row['estado']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $row['resultado'] == 'Positivo' ? 'success' : 
                                                        ($row['resultado'] == 'Negativo' ? 'danger' : 
                                                        ($row['resultado'] == 'Neutral' ? 'warning' : 'secondary')); 
                                                ?>">
                                                    <?php echo $row['resultado']; ?>
                                                </span>
                                            </td>
                                            <td>G<?php echo number_format((float)($row['valor_potencial'] ?? 0), 0, '', '.'); ?></td>
                                            <td>
                                                <a href="<?=SeguimientoRoutes::ver((int)$row['id'])?>" class="btn btn-sm btn-info" title="Ver Detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if (!$cerrado): ?>
                                                    <a href="<?=SeguimientoRoutes::editar((int)$row['id'])?>" class="btn btn-sm btn-primary" title="Editar"><i class="fas fa-edit"></i></a>
                                                    <a href="<?=SeguimientoRoutes::eliminar((int)$row['id'])?>" class="btn btn-sm btn-danger" title="Eliminar"><i class="fas fa-trash"></i></a>
                                                <?php else: ?>
                                                    <span class="btn btn-sm btn-secondary disabled" title="Seguimiento cerrado"><i class="fas fa-lock"></i></span>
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
            
            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>

    <script src="assets/js/seguimiento-dashboard.js"></script>
</body>
</html> 
