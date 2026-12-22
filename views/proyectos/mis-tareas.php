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
                    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-tasks"></i> Mis tareas</h1>
                    <a href="<?=ProyectoRoutes::index()?>" class="btn btn-sm btn-secondary"><i class="fas fa-project-diagram"></i> Proyectos</a>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tareas abiertas (<?= count($tareas) ?>)</h6>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover" id="pmMisTareasTable">
                            <thead>
                                <tr>
                                    <th>Tarea</th>
                                    <th>Proyecto</th>
                                    <th>Asignado</th>
                                    <th>Estado</th>
                                    <th>Prioridad</th>
                                    <th>Vence</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tareas)): ?>
                                <tr><td colspan="7" class="text-center text-muted">No tiene tareas abiertas.</td></tr>
                                <?php else: ?>
                                <?php foreach ($tareas as $t):
                                    $vencida = $t['fecha_limite'] && strtotime($t['fecha_limite']) < strtotime('today');
                                ?>
                                <tr class="<?= $vencida ? 'table-warning' : '' ?>">
                                    <td><strong><?= htmlentities($t['titulo']) ?></strong></td>
                                    <td>
                                        <a href="<?=ProyectoRoutes::ver(['id'=>(int)$t['proyecto_id']])?>"><?= htmlentities($t['proyecto_nombre']) ?></a>
                                    </td>
                                    <td><?= htmlentities($t['asignado_nombre'] ?? '—') ?></td>
                                    <td><span class="badge badge-<?= pm_estado_tarea_badge_class($t['estado']) ?>"><?= pm_estado_label($t['estado']) ?></span></td>
                                    <td><span class="badge badge-<?= pm_prioridad_badge_class($t['prioridad']) ?>"><?= ucfirst($t['prioridad']) ?></span></td>
                                    <td><?= $t['fecha_limite'] ? date('d/m/Y', strtotime($t['fecha_limite'])) : '—' ?></td>
                                    <td>
                                        <a href="<?=ProyectoRoutes::tablero(['proyecto_id'=>(int)$t['proyecto_id']])?>" class="btn btn-sm btn-info" title="Tablero"><i class="fas fa-columns"></i></a>
                                        <a href="<?=ProyectoRoutes::editarTarea(['id'=>(int)$t['id']])?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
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
<?php if ($include_datatables): ?>
<script src="assets/js/proyectos-mis-tareas.js"></script>
<?php endif; ?>
</body>
</html>
