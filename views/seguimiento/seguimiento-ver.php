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
                            <i class="fas fa-eye mr-2"></i>Detalles del Seguimiento
                        </h1>
                        <div>
                            <?php if (!SeguimientoService::estaCerrado($seguimiento)): ?>
                                <a href="<?=SeguimientoRoutes::editar((int)$seguimiento['id'])?>" class="btn btn-primary btn-sm"><i class="fas fa-edit mr-2"></i>Editar</a>
                            <?php else: ?>
                                <span class="btn btn-secondary btn-sm disabled"><i class="fas fa-lock mr-2"></i>Historial cerrado</span>
                            <?php endif; ?>
                            <a href="<?=SeguimientoRoutes::dashboard()?>" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left mr-2"></i>Volver
                            </a>
                        </div>
                    </div>
                    <?php include __DIR__.'/_mensajes.php'; ?>

                    <!-- Información del Seguimiento -->
                    <div class="row">
                        <!-- Información Básica -->
                        <div class="col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-info-circle mr-2"></i>Información del Seguimiento
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="font-weight-bold text-primary">Asunto</h6>
                                            <p class="mb-3"><?php echo htmlspecialchars((string)($seguimiento['asunto']??'')); ?></p>
                                            
                                            <h6 class="font-weight-bold text-primary">Descripción</h6>
                                            <p class="mb-3"><?php echo nl2br(htmlspecialchars((string)($seguimiento['descripcion']??''))); ?></p>
                                            
                                            <h6 class="font-weight-bold text-primary">Resultado</h6>
                                            <p class="mb-3">
                                                <span class="badge badge-<?php 
                                                    echo $seguimiento['resultado'] == 'Positivo' ? 'success' : 
                                                        ($seguimiento['resultado'] == 'Negativo' ? 'danger' : 
                                                        ($seguimiento['resultado'] == 'Neutral' ? 'warning' : 'secondary')); 
                                                ?>">
                                                    <?php echo $seguimiento['resultado']; ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="font-weight-bold text-primary">Tipo de Seguimiento</h6>
                                            <p class="mb-3">
                                                <span class="badge badge-<?php 
                                                    echo $seguimiento['tipo_seguimiento'] == 'Reunión' ? 'primary' : 
                                                        ($seguimiento['tipo_seguimiento'] == 'Llamada' ? 'success' : 
                                                        ($seguimiento['tipo_seguimiento'] == 'Email' ? 'info' : 'secondary')); 
                                                ?>">
                                                    <?php echo $seguimiento['tipo_seguimiento']; ?>
                                                </span>
                                            </p>
                                            
                                            <h6 class="font-weight-bold text-primary">Estado</h6>
                                            <p class="mb-3">
                                                <span class="badge badge-<?php 
                                                    echo $seguimiento['estado'] == 'Completado' ? 'success' : 
                                                        ($seguimiento['estado'] == 'En Proceso' ? 'warning' : 
                                                        ($seguimiento['estado'] == 'Cancelado' ? 'danger' : 'secondary')); 
                                                ?>">
                                                    <?php echo $seguimiento['estado']; ?>
                                                </span>
                                            </p>
                                            
                                            <h6 class="font-weight-bold text-primary">Valor Potencial</h6>
                                            <p class="mb-3">G<?php echo number_format((float)($seguimiento['valor_potencial']??0), 0, '', '.'); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fechas -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-calendar mr-2"></i>Fechas
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="font-weight-bold text-primary">Fecha de Seguimiento</h6>
                                            <p class="mb-3"><?php echo date('d/m/Y', strtotime($seguimiento['fecha_seguimiento'])); ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="font-weight-bold text-primary">Próximo Seguimiento</h6>
                                            <p class="mb-3">
                                                <?php echo $seguimiento['fecha_proximo_seguimiento'] ? date('d/m/Y', strtotime($seguimiento['fecha_proximo_seguimiento'])) : 'No programado'; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Acciones y Observaciones -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-tasks mr-2"></i>Acciones y Observaciones
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="font-weight-bold text-primary">Acciones Realizadas</h6>
                                            <p class="mb-3"><?php echo $seguimiento['acciones_realizadas'] ? nl2br(htmlspecialchars($seguimiento['acciones_realizadas'])) : 'No especificado'; ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="font-weight-bold text-primary">Acciones Pendientes</h6>
                                            <p class="mb-3"><?php echo $seguimiento['acciones_pendientes'] ? nl2br(htmlspecialchars($seguimiento['acciones_pendientes'])) : 'No especificado'; ?></p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="font-weight-bold text-primary">Observaciones</h6>
                                            <p class="mb-3"><?php echo $seguimiento['observaciones'] ? nl2br(htmlspecialchars($seguimiento['observaciones'])) : 'No especificado'; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Información del Cliente y Responsable -->
                        <div class="col-lg-4">
                            <!-- Información del Cliente -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-user mr-2"></i>Cliente
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <h6 class="font-weight-bold text-primary"><?php echo htmlspecialchars((string)($seguimiento['cliente_nombre']??'')); ?></h6>
                                    <?php if ($seguimiento['cliente_email']): ?>
                                        <p class="mb-1"><i class="fas fa-envelope mr-2"></i><?php echo htmlspecialchars((string)($seguimiento['cliente_email']??'')); ?></p>
                                    <?php endif; ?>
                                    <?php if ($seguimiento['cliente_telefono']): ?>
                                        <p class="mb-1"><i class="fas fa-phone mr-2"></i><?php echo htmlspecialchars((string)($seguimiento['cliente_telefono']??'')); ?></p>
                                    <?php endif; ?>
                                    <a href="<?=ClienteRoutes::editar((int)$seguimiento['cliente_id'])?>" class="btn btn-sm btn-outline-primary mt-2">
                                        <i class="fas fa-external-link-alt mr-1"></i>Ver Cliente
                                    </a>
                                </div>
                            </div>

                            <!-- Información del Responsable -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-user-tie mr-2"></i>Responsable
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <h6 class="font-weight-bold text-primary"><?php echo htmlspecialchars((string)($seguimiento['responsable_nombre']??'')); ?></h6>
                                    <?php if ($seguimiento['responsable_email']): ?>
                                        <p class="mb-1"><i class="fas fa-envelope mr-2"></i><?php echo htmlspecialchars((string)($seguimiento['responsable_email']??'')); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Información del Sistema -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-cog mr-2"></i>Información del Sistema
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <h6 class="font-weight-bold text-primary">ID del Seguimiento</h6>
                                    <p class="mb-3">#<?php echo $seguimiento['id']; ?></p>
                                    
                                    <h6 class="font-weight-bold text-primary">Fecha de Creación</h6>
                                    <p class="mb-3"><?php echo date('d/m/Y H:i', strtotime($seguimiento['created_at'] ?: 'now')); ?></p>
                                    
                                    <?php if (!empty($seguimiento['updated_at'])): ?>
                                        <h6 class="font-weight-bold text-primary">Última Actualización</h6>
                                        <p class="mb-3"><?php echo date('d/m/Y H:i', strtotime($seguimiento['updated_at'])); ?></p>
                                    <?php endif; ?>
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
