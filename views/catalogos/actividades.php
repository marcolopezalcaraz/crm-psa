<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body>
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include 'components/sidebar-dynamic.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include 'components/topbar-dynamic.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Catálogo de Actividades</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Formulario de Actividad -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <?= $actividad_editar ? 'Editar Actividad' : 'Agregar Nueva Actividad' ?>
                                    </h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <?php include 'components/alerts.php'; ?>

                                    <form action="<?=CatalogoRoutes::actividades()?>" method="POST">
                                        <input type="hidden" name="accion" value="guardar">
                                        <?php if ($actividad_editar): ?>
                                            <input type="hidden" name="actividad_id" value="<?= $actividad_editar['id'] ?>">
                                        <?php endif; ?>
                                        
                                        <div class="form-group">
                                            <label for="nombre" class="font-weight-bold text-primary">Nombre de la Actividad *</label>
                                            <input type="text" name="nombre" id="nombre" class="form-control" 
                                                   value="<?= $actividad_editar ? htmlentities($actividad_editar['descripcion']) : '' ?>" 
                                                   placeholder="Ej: Auditoría de Estados Financieros" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="departamento_id" class="font-weight-bold text-primary">Departamento *</label>
                                            <select name="departamento_id" id="departamento_id" class="form-control" required>
                                                <option value="">Seleccione un departamento</option>
                                                <?php foreach ($departamentos as $departamento): ?>
                                                    <option value="<?= $departamento['id'] ?>" 
                                                            <?= ($actividad_editar && $actividad_editar['departamento_id'] == $departamento['id']) ? 'selected' : '' ?>>
                                                        <?= htmlentities($departamento['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-save"></i> 
                                                <?= $actividad_editar ? 'Actualizar Actividad' : 'Agregar Actividad' ?>
                                            </button>
                                        </div>
                                        
                                        <?php if ($actividad_editar): ?>
                                            <div class="form-group">
                                                <a href="<?=CatalogoRoutes::actividades()?>" class="btn btn-secondary btn-block">
                                                    <i class="fas fa-times"></i> Cancelar Edición
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Lista de Actividades -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Lista de Actividades</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="actividadesTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Actividad</th>
                                                    <th>Departamento</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($actividades)): ?>
                                                    <tr>
                                                        <td colspan="3" class="text-center text-muted">
                                                            <i class="fas fa-info-circle"></i> No hay actividades registradas
                                                        </td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($actividades as $actividad): ?>
                                                        <tr>
                                                            <td><?= htmlentities($actividad['descripcion']) ?></td>
                                                            <td>
                                                                <span class="badge badge-primary">
                                                                    <?= htmlentities($actividad['departamento_nombre']) ?>
                                                                </span>
                                                            </td>
                                                            <td><span class="badge badge-<?=$actividad['activo']?'success':'secondary'?>"><?=$actividad['activo']?'Activa':'Inactiva'?></span></td>
                                                            <td>
                                                                <a href="<?=CatalogoRoutes::actividades(['editar'=>(int)$actividad['id']])?>"
                                                                   class="btn btn-sm btn-info" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <form method="POST" action="<?=CatalogoRoutes::actividades()?>" class="d-inline" onsubmit="return confirm('¿Seguro que quieres <?=$actividad['activo']?'desactivar':'activar'?> esta actividad?')">
                                                                    <input type="hidden" name="accion" value="alternar"><input type="hidden" name="actividad_id" value="<?=(int)$actividad['id']?>">
                                                                    <button type="submit" class="btn btn-sm <?=$actividad['activo']?'btn-warning':'btn-success'?>" title="<?=$actividad['activo']?'Desactivar':'Activar'?>"><i class="fas fa-power-off"></i></button>
                                                                </form>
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

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>

    <script src="assets/js/actividades-catalogo.js"></script>

</body>

</html> 
