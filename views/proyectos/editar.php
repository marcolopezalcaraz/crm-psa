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
                    <h1 class="h3 mb-0 text-gray-800">Editar proyecto</h1>
                    <a href="<?=ProyectoRoutes::ver(['id'=>$proyecto_id])?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
                </div>

                <?php if ($mensaje_error): ?>
                <div class="alert alert-danger"><?= htmlentities($mensaje_error) ?></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $proyecto_id ?>">
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Nombre *</label>
                                <input type="text" name="nombre" class="form-control" required maxlength="255"
                                       value="<?= htmlentities($_POST['nombre'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="4"><?= htmlentities($_POST['descripcion'] ?? '') ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold text-primary">Responsable *</label>
                                    <select name="responsable_id" class="form-control" required>
                                        <?php foreach ($usuarios as $u): ?>
                                        <option value="<?= (int) $u['id'] ?>"
                                            <?= (int) ($_POST['responsable_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>>
                                            <?= htmlentities($u['name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 form-group">
                                    <label class="font-weight-bold text-primary">Estado</label>
                                    <select name="estado" class="form-control">
                                        <?php foreach (PM_PROYECTO_ESTADOS as $e): ?>
                                        <option value="<?= $e ?>" <?= ($_POST['estado'] ?? '') === $e ? 'selected' : '' ?>><?= pm_estado_label($e) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">Fecha inicio</label>
                                    <input type="date" name="fecha_inicio" class="form-control" value="<?= htmlentities($_POST['fecha_inicio'] ?? '') ?>">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">Fecha fin</label>
                                    <input type="date" name="fecha_fin" class="form-control" value="<?= htmlentities($_POST['fecha_fin'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Miembros</label>
                                <select name="miembros[]" class="form-control" multiple size="8">
                                    <?php
                                    $sel = array_map('intval', (array) ($_POST['miembros'] ?? []));
                                    foreach ($usuarios as $u):
                                        if ((int) $u['id'] === (int) ($_POST['responsable_id'] ?? 0)) continue;
                                    ?>
                                    <option value="<?= (int) $u['id'] ?>" <?= in_array((int) $u['id'], $sel, true) ? 'selected' : '' ?>>
                                        <?= htmlentities($u['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                            <?php if ($auth->hasPermission('pm.proyectos.delete')): ?>
                            <a href="<?=ProyectoRoutes::archivar(['id'=>$proyecto_id])?>" class="btn btn-outline-secondary ml-2"
                               data-confirm="¿Archivar este proyecto?"><i class="fas fa-archive"></i> Archivar</a>
                            <?php endif; ?>
                        </form>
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
