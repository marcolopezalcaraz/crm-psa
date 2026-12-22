<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<link rel="stylesheet" href="assets/css/proyectos-tablero.css">
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-columns text-info"></i> Tablero</h1>
                        <p class="text-muted mb-0"><?= htmlentities($proyecto['nombre']) ?></p>
                    </div>
                    <div>
                        <a href="<?=ProyectoRoutes::ver(['id'=>$proyecto_id])?>" class="btn btn-sm btn-primary"><i class="fas fa-list"></i> Lista</a>
                        <a href="<?=ProyectoRoutes::index()?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Proyectos</a>
                    </div>
                </div>

                <div id="pmKanbanMsg" class="alert d-none"></div>

                <div class="pm-kanban" data-proyecto-id="<?= $proyecto_id ?>" data-estado-url="<?=ProyectoRoutes::actualizarEstadoTarea()?>">
                    <?php foreach ($columnas as $estado => $meta): ?>
                    <div class="pm-kanban-col" data-estado="<?= htmlentities($estado) ?>">
                        <h6 class="text-<?= $meta['class'] ?>"><?= htmlentities($meta['label']) ?>
                            <span class="badge badge-light text-dark"><?= count($tareas_por_estado[$estado]) ?></span>
                        </h6>
                        <div class="pm-kanban-list" data-estado="<?= htmlentities($estado) ?>">
                            <?php foreach ($tareas_por_estado[$estado] as $t): ?>
                            <div class="pm-kanban-card" draggable="true" data-tarea-id="<?= (int) $t['id'] ?>">
                                <div class="card-title"><?= htmlentities($t['titulo']) ?></div>
                                <?php if ($t['asignado_nombre']): ?>
                                <small class="text-muted"><i class="fas fa-user"></i> <?= htmlentities($t['asignado_nombre']) ?></small>
                                <?php endif; ?>
                                <?php if ($t['fecha_limite']): ?>
                                <br><small class="<?= strtotime($t['fecha_limite']) < strtotime('today') ? 'text-danger' : 'text-muted' ?>">
                                    <i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($t['fecha_limite'])) ?>
                                </small>
                                <?php endif; ?>
                                <div class="mt-1 d-flex justify-content-between align-items-center">
                                    <span class="badge badge-<?= pm_prioridad_badge_class($t['prioridad']) ?>"><?= ucfirst($t['prioridad']) ?></span>
                                    <a href="<?=ProyectoRoutes::editarTarea(['id'=>(int)$t['id']])?>" class="btn btn-xs btn-link p-0" title="Editar"><i class="fas fa-edit"></i></a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <p class="text-muted small"><i class="fas fa-info-circle"></i> Arrastre las tarjetas entre columnas para cambiar el estado.</p>

            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
<script src="assets/js/proyectos-tablero.js"></script>
</body>
</html>
