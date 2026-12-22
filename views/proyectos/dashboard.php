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
                    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-project-diagram text-primary"></i> Gestión de Proyectos</h1>
                    <div>
                        <a href="<?=ProyectoRoutes::misTareas()?>" class="btn btn-sm btn-outline-primary shadow-sm mr-1">
                            <i class="fas fa-tasks"></i> Mis tareas
                            <?php if ($mis_tareas_count > 0): ?>
                            <span class="badge badge-primary"><?= $mis_tareas_count ?></span>
                            <?php endif; ?>
                        </a>
                        <?php if ($auth->hasPermission('pm.proyectos.create')): ?>
                        <a href="<?=ProyectoRoutes::crear()?>" class="btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-plus"></i> Nuevo proyecto
                        </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Proyectos <?= $mostrar_archivados ? 'archivados' : 'activos' ?></div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($proyectos) ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Mis tareas abiertas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $mis_tareas_count ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Proyectos</h6>
                        <div>
                            <?php if ($mostrar_archivados): ?>
                            <a href="<?=ProyectoRoutes::index()?>" class="btn btn-sm btn-outline-secondary">Ver activos</a>
                            <?php else: ?>
                            <a href="<?=ProyectoRoutes::index(['archivados'=>1])?>" class="btn btn-sm btn-outline-secondary">Ver archivados</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="pmProyectosTable" width="100%">
                                <thead>
                                    <tr>
                                        <th>Proyecto</th>
                                        <th>Responsable</th>
                                        <th>Estado</th>
                                        <th>Tareas abiertas</th>
                                        <th>Miembros</th>
                                        <th>Actualizado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($proyectos)): ?>
                                    <tr><td colspan="7" class="text-center text-muted">No hay proyectos para mostrar.</td></tr>
                                    <?php else: ?>
                                    <?php foreach ($proyectos as $p): ?>
                                    <tr>
                                        <td>
                                            <a href="<?=ProyectoRoutes::ver(['id'=>(int)$p['id']])?>" class="font-weight-bold"><?= htmlentities($p['nombre']) ?></a>
                                            <?php if (!empty($p['descripcion'])): ?>
                                            <br><small class="text-muted"><?= htmlentities(mb_strimwidth($p['descripcion'], 0, 80, '…')) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlentities($p['responsable_nombre']) ?></td>
                                        <td>
                                            <span class="badge badge-<?= $p['estado'] === 'activo' ? 'success' : 'secondary' ?>">
                                                <?= pm_estado_label($p['estado']) ?>
                                            </span>
                                        </td>
                                        <td><?= (int) $p['tareas_abiertas'] ?></td>
                                        <td><?= (int) $p['total_miembros'] ?></td>
                                        <td><small><?= date('d/m/Y H:i', strtotime($p['updated_at'])) ?></small></td>
                                        <td>
                                            <a href="<?=ProyectoRoutes::tablero(['proyecto_id'=>(int)$p['id']])?>" class="btn btn-sm btn-info" title="Tablero"><i class="fas fa-columns"></i></a>
                                            <a href="<?=ProyectoRoutes::ver(['id'=>(int)$p['id']])?>" class="btn btn-sm btn-primary" title="Ver"><i class="fas fa-eye"></i></a>
                                            <?php if ($auth->hasPermission('pm.proyectos.edit') && pm_puede_editar_proyecto($pdo, $user_id, $user_role, (int) $p['id'])): ?>
                                            <a href="<?=ProyectoRoutes::editar(['id'=>(int)$p['id']])?>" class="btn btn-sm btn-warning" title="Editar"><i class="fas fa-edit"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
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
<?php include 'components/scripts.php'; ?>
<?php if ($include_datatables && !empty($proyectos)): ?>
<script src="assets/js/proyectos-dashboard.js"></script>
<?php endif; ?>
</body>
</html>
