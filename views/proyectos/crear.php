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
                    <h1 class="h3 mb-0 text-gray-800">Nuevo proyecto</h1>
                    <a href="<?=ProyectoRoutes::index()?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
                </div>

                <?php if ($mensaje_error): ?>
                <div class="alert alert-danger"><?= htmlentities($mensaje_error) ?></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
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
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-primary">Responsable *</label>
                                    <select name="responsable_id" class="form-control" required>
                                        <option value="">— Seleccionar —</option>
                                        <?php foreach ($usuarios as $u): ?>
                                        <option value="<?= (int) $u['id'] ?>"
                                            <?= (int) ($_POST['responsable_id'] ?? $user_id) === (int) $u['id'] ? 'selected' : '' ?>>
                                            <?= htmlentities($u['name']) ?>
                                        </option>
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
                                <label class="font-weight-bold text-primary">Miembros del equipo</label>
                                <select name="miembros[]" class="form-control" multiple size="8">
                                    <?php
                                    $sel = array_map('intval', (array) ($_POST['miembros'] ?? []));
                                    foreach ($usuarios as $u):
                                    ?>
                                    <option value="<?= (int) $u['id'] ?>" <?= in_array((int) $u['id'], $sel, true) ? 'selected' : '' ?>>
                                        <?= htmlentities($u['name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Mantenga Ctrl para seleccionar varios. El responsable se agrega automáticamente.</small>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Crear proyecto</button>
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
