<!DOCTYPE html>
<html lang="es">
<?php 
$page_title = 'Ver Registros | Russell Bedford Paraguay';
$include_datatables = true;
include 'components/head.php'; 
?>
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
                        <h1 class="h3 mb-0 text-gray-800">Ver Registros de Actividades</h1>
                        <a href="<?= ActividadRoutes::perfil() ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver al Perfil
                        </a>
                    </div>

                    <!-- Filtros -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" class="row">
                                <div class="col-md-2">
                                    <label for="fecha_desde">Fecha Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= htmlentities($fecha_desde) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label for="fecha_hasta">Fecha Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= htmlentities($fecha_hasta) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label for="usuario_id">Usuario</label>
                                    <select name="usuario_id" id="usuario_id" class="form-control">
                                        <option value="">Todos los usuarios</option>
                                        <?php foreach ($usuarios as $usuario): ?>
                                            <option value="<?= $usuario['id'] ?>" <?= $usuario_id == $usuario['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($usuario['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="cliente_id">Cliente</label>
                                    <select name="cliente_id" id="cliente_id" class="form-control">
                                        <option value="">Todos los clientes</option>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <option value="<?= $cliente['id'] ?>" <?= $cliente_id == $cliente['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($cliente['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="departamento_id">Departamento</label>
                                    <select name="departamento_id" id="departamento_id" class="form-control">
                                        <option value="">Todos los departamentos</option>
                                        <?php foreach ($departamentos as $departamento): ?>
                                            <option value="<?= $departamento['id'] ?>" <?= $departamento_id == $departamento['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($departamento['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Filtrar
                                        </button>
                                        <a href="<?= ActividadRoutes::registros() ?>" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Limpiar
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Registros de Actividades</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="registrosTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Usuario</th>
                                                    <th>Cliente</th>
                                                    <th>Departamento</th>
                                                    <th>Actividad</th>
                                                    <th>Mes</th>
                                                    <th>Hora Inicio</th>
                                                    <th>Hora Fin</th>
                                                    <th>Comentario</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($registros as $registro): ?>
                                                    <tr>
                                                        <td><?= htmlentities($registro['fecha_actividad']) ?></td>
                                                        <td><?= htmlentities($registro['usuario_nombre'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['cliente_nombre'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['departamento_nombre'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['actividad_nombre'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['mes'] ?? '') ?></td>
                                                        <td><?= htmlentities($registro['hora_inicio'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['hora_fin'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['comentario_adicional'] ?? '') ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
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

    

<script src="assets/js/registros.js"></script>
</body>
</html> 
