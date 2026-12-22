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
                <div class="alert alert-success alert-dismissible fade show"><?= htmlentities($mensaje) ?><button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlentities($error) ?></div>
                <?php endif; ?>

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800"><?= htmlentities($proyecto['nombre']) ?></h1>
                        <span class="badge badge-<?= $proyecto['estado'] === 'activo' ? 'success' : 'secondary' ?>"><?= pm_estado_label($proyecto['estado']) ?></span>
                    </div>
                    <div>
                        <a href="<?=ProyectoRoutes::tablero(['proyecto_id'=>$proyecto_id])?>" class="btn btn-sm btn-info shadow-sm"><i class="fas fa-columns"></i> Tablero</a>
                        <?php if ($puede_editar_proyecto): ?>
                        <a href="<?=ProyectoRoutes::editar(['id'=>$proyecto_id])?>" class="btn btn-sm btn-warning shadow-sm"><i class="fas fa-edit"></i> Editar</a>
                        <?php endif; ?>
                        <a href="<?=ProyectoRoutes::index()?>" class="btn btn-sm btn-secondary shadow-sm"><i class="fas fa-arrow-left"></i> Proyectos</a>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-5">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Detalle</h6></div>
                            <div class="card-body">
                                <?php if ($proyecto['descripcion']): ?>
                                <p><?= nl2br(htmlentities($proyecto['descripcion'])) ?></p>
                                <?php endif; ?>
                                <p><strong>Responsable:</strong> <?= htmlentities($proyecto['responsable_nombre']) ?></p>
                                <p><strong>Creado por:</strong> <?= htmlentities($proyecto['creador_nombre']) ?></p>
                                <?php if ($proyecto['fecha_inicio'] || $proyecto['fecha_fin']): ?>
                                <p><strong>Fechas:</strong>
                                    <?= $proyecto['fecha_inicio'] ? date('d/m/Y', strtotime($proyecto['fecha_inicio'])) : '—' ?>
                                    →
                                    <?= $proyecto['fecha_fin'] ? date('d/m/Y', strtotime($proyecto['fecha_fin'])) : '—' ?>
                                </p>
                                <?php endif; ?>
                                <p class="mb-0"><strong>Equipo:</strong></p>
                                <ul class="mb-0 pl-3">
                                    <?php foreach ($miembros as $m): ?>
                                    <li><?= htmlentities($m['name']) ?> <small class="text-muted">(<?= $m['rol'] === 'owner' ? 'Responsable' : 'Miembro' ?>)</small></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <?php if (pm_puede_gestionar_tarea($pdo, $user_id, $user_role, $proyecto_id, null, $puede_manage_tareas)): ?>
                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-plus"></i> Nueva tarea</h6></div>
                            <div class="card-body">
                                <form method="post" class="form-row">
                                    <input type="hidden" name="crear_tarea" value="1">
                                    <div class="form-group col-md-6">
                                        <input type="text" name="titulo" class="form-control" placeholder="Título *" required maxlength="255">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <select name="asignado_id" class="form-control">
                                            <option value="">Sin asignar</option>
                                            <?php foreach ($miembros as $m): ?>
                                            <option value="<?= (int) $m['user_id'] ?>"><?= htmlentities($m['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <select name="prioridad" class="form-control">
                                            <?php foreach (PM_TAREA_PRIORIDADES as $pr): ?>
                                            <option value="<?= $pr ?>" <?= $pr === 'media' ? 'selected' : '' ?>><?= ucfirst($pr) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-8">
                                        <input type="text" name="descripcion" class="form-control" placeholder="Descripción breve">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <input type="date" name="fecha_limite" class="form-control" title="Fecha límite">
                                    </div>
                                    <div class="form-group col-md-2">
                                        <button type="submit" class="btn btn-primary btn-block">Agregar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Tareas (<?= count($tareas) ?>)</h6></div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Tarea</th>
                                    <th>Asignado</th>
                                    <th>Estado</th>
                                    <th>Prioridad</th>
                                    <th>Vence</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tareas)): ?>
                                <tr><td colspan="6" class="text-muted text-center">Sin tareas aún.</td></tr>
                                <?php else: ?>
                                <?php foreach ($tareas as $t): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlentities($t['titulo']) ?></strong>
                                        <?php if ($t['descripcion']): ?><br><small><?= htmlentities($t['descripcion']) ?></small><?php endif; ?>
                                    </td>
                                    <td><?= htmlentities($t['asignado_nombre'] ?? '—') ?></td>
                                    <td><span class="badge badge-<?= pm_estado_tarea_badge_class($t['estado']) ?>"><?= pm_estado_label($t['estado']) ?></span></td>
                                    <td><span class="badge badge-<?= pm_prioridad_badge_class($t['prioridad']) ?>"><?= ucfirst($t['prioridad']) ?></span></td>
                                    <td><?= $t['fecha_limite'] ? date('d/m/Y', strtotime($t['fecha_limite'])) : '—' ?></td>
                                    <td>
                                        <?php
                                        $puede_t = pm_puede_gestionar_tarea($pdo, $user_id, $user_role, $proyecto_id, $t['asignado_id'] ? (int) $t['asignado_id'] : null, $puede_manage_tareas);
                                        if ($puede_t):
                                        ?>
                                        <a href="<?=ProyectoRoutes::editarTarea(['id'=>(int)$t['id']])?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                        <?php if ($auth->hasPermission('pm.tareas.manage') || pm_puede_editar_proyecto($pdo, $user_id, $user_role, $proyecto_id)): ?>
                                        <a href="<?=ProyectoRoutes::eliminarTarea(['id'=>(int)$t['id']])?>" class="btn btn-sm btn-danger" data-confirm="¿Eliminar esta tarea?"><i class="fas fa-trash"></i></a>
                                        <?php endif; ?>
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
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
<script src="assets/js/proyectos-formularios.js"></script>
</body>
</html>
