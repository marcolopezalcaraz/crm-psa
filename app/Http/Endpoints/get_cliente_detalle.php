<?php
require_once dirname(__DIR__, 3).'/includes/db.php';
require_once dirname(__DIR__, 3).'/includes/rbac_config.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3).'/includes/clientes_module.php';

$auth = new AuthMiddleware();
$auth->requirePermission('registros.view');
$cliente_id = filter_input(INPUT_GET, 'cliente_id', FILTER_VALIDATE_INT);
if (!$cliente_id) {
    http_response_code(422);
    echo '<div class="alert alert-danger">ID de cliente no válido.</div>';
    exit;
}
$scope=CrmVisibility::customerScope($auth);
if(!CrmVisibility::canAccessResponsibleRecord($pdo,'cliente',(int)$cliente_id,$scope)){
    http_response_code(404);echo '<div class="alert alert-danger">Cliente no encontrado.</div>';exit;
}
try {
    extract(clientes_reporte_service($pdo)->detalle($cliente_id, $_GET), EXTR_SKIP);
} catch (InvalidArgumentException $e) {
    http_response_code(404);
    echo '<div class="alert alert-danger">'.htmlspecialchars($e->getMessage()).'</div>';
    exit;
} catch (Throwable $e) {
    error_log('Error obteniendo detalle del cliente: '.$e->getMessage());
    http_response_code(500);
    echo '<div class="alert alert-danger">No se pudo cargar el detalle.</div>';
    exit;
}
?>
<div class="container-fluid">
    <!-- Información del Cliente -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-building"></i> 
                        <?= htmlentities($cliente['nombre']) ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>RUC:</strong> <?= htmlentities($cliente['ruc']) ?></p>
                            <p><strong>Estado:</strong> 
                                <?php if ($cliente['estado'] == 'Activo'): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactivo</span>
                                <?php endif; ?>
                            </p>
                            <p><strong>Ciudad:</strong> <?= $cliente['ciudad_nombre'] ? htmlentities($cliente['ciudad_nombre']) : 'No especificada' ?></p>
                            <p><strong>Ente:</strong> <?= $cliente['ente_nombre'] ? htmlentities($cliente['ente_nombre']) : 'No especificado' ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Rubro:</strong> <?= $cliente['rubro_nombre'] ? htmlentities($cliente['rubro_nombre']) : 'No especificado' ?></p>
                            <p><strong>Responsable:</strong> <?= $cliente['gerente_nombre'] ? htmlentities($cliente['gerente_nombre']) : 'No asignado' ?></p>
                            <p><strong>Teléfono:</strong> <?= $cliente['telefono'] ? htmlentities($cliente['telefono']) : 'No especificado' ?></p>
                            <p><strong>Email:</strong> <?= $cliente['email'] ? htmlentities($cliente['email']) : 'No especificado' ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Métricas del Período -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Horas del Período</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $total_horas ?>h <?= $total_minutos ?>m
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Actividades</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $total_actividades ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Departamentos Involucrados</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($resumen_departamentos) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-sitemap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Usuarios Involucrados</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= count($resumen_usuarios) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Resúmenes -->
    <div class="row mb-4">
        <!-- Resumen por Departamento -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Horas por Departamento</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($resumen_departamentos)): ?>
                        <p class="text-muted text-center">No hay actividades registradas en este período</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Departamento</th>
                                        <th>Actividades</th>
                                        <th>Horas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($resumen_departamentos as $dept): ?>
                                        <tr>
                                            <td><?= htmlentities($dept['departamento']) ?></td>
                                            <td><span class="badge badge-info"><?= $dept['actividades'] ?></span></td>
                                            <td><strong><?= $dept['horas'] ?>h <?= $dept['minutos'] ?>m</strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Resumen por Usuario -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Horas por Usuario</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($resumen_usuarios)): ?>
                        <p class="text-muted text-center">No hay actividades registradas en este período</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Actividades</th>
                                        <th>Horas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($resumen_usuarios as $user): ?>
                                        <tr>
                                            <td><?= htmlentities($user['usuario']) ?></td>
                                            <td><span class="badge badge-info"><?= $user['actividades'] ?></span></td>
                                            <td><strong><?= $user['horas'] ?>h <?= $user['minutos'] ?>m</strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Actividades -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Actividades del Período (<?= date('d/m/Y', strtotime($fecha_desde)) ?> - <?= date('d/m/Y', strtotime($fecha_hasta)) ?>)
                    </h6>
                </div>
                <div class="card-body">
                    <?php if (empty($actividades)): ?>
                        <p class="text-muted text-center">No hay actividades registradas en este período</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <th>Departamento</th>
                                        <th>Actividad</th>
                                        <th>Horas</th>
                                        <th>Comentario</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($actividades as $actividad): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($actividad['fecha_actividad'])) ?></td>
                                            <td><?= htmlentities($actividad['usuario_nombre']) ?></td>
                                            <td><?= htmlentities($actividad['departamento_nombre']) ?></td>
                                            <td><?= htmlentities($actividad['actividad_nombre']) ?></td>
                                            <td>
                                                <strong><?= $actividad['horas'] ?>h <?= $actividad['minutos'] ?>m</strong>
                                            </td>
                                            <td>
                                                <?php if ($actividad['comentario_adicional']): ?>
                                                    <small class="text-muted"><?= htmlentities($actividad['comentario_adicional']) ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div> 

