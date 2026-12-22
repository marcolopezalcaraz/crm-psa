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
                    <h1 class="h3 mb-0 text-gray-800">Editar tarea</h1>
                    <a href="<?=ProyectoRoutes::ver(['id'=>$proyecto_id])?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Proyecto</a>
                </div>

                <p class="text-muted">Proyecto: <strong><?= htmlentities($tarea['proyecto_nombre']) ?></strong></p>

                <?php if ($mensaje_error): ?>
                <div class="alert alert-danger"><?= htmlentities($mensaje_error) ?></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $tarea_id ?>">
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Título *</label>
                                <input type="text" name="titulo" class="form-control" required maxlength="255"
                                       value="<?= htmlentities($tarea['titulo'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="3"><?= htmlentities($tarea['descripcion'] ?? '') ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-primary">Asignado</label>
                                    <select name="asignado_id" class="form-control">
                                        <option value="">Sin asignar</option>
                                        <?php foreach ($miembros as $m): ?>
                                        <option value="<?= (int) $m['user_id'] ?>"
                                            <?= (int) ($tarea['asignado_id'] ?? 0) === (int) $m['user_id'] ? 'selected' : '' ?>>
                                            <?= htmlentities($m['name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">Estado</label>
                                    <select name="estado" class="form-control">
                                        <?php foreach (PM_TAREA_ESTADOS as $e): ?>
                                        <option value="<?= $e ?>" <?= ($tarea['estado'] ?? '') === $e ? 'selected' : '' ?>><?= pm_estado_label($e) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label class="font-weight-bold text-primary">Prioridad</label>
                                    <select name="prioridad" class="form-control">
                                        <?php foreach (PM_TAREA_PRIORIDADES as $pr): ?>
                                        <option value="<?= $pr ?>" <?= ($tarea['prioridad'] ?? '') === $pr ? 'selected' : '' ?>><?= ucfirst($pr) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">Fecha límite</label>
                                    <input type="date" name="fecha_limite" class="form-control"
                                           value="<?= htmlentities($tarea['fecha_limite'] ?? '') ?>">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
</body>
</html>
