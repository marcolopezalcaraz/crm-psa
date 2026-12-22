<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <?php if (defined('CRM_FRONT_CONTROLLER') && CRM_FRONT_CONTROLLER): ?>
    <base href="/">
    <?php endif; ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Ver Registros | Russell Bedford Paraguay</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="/assets/lib/fonts/local-fonts.css" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Russell Bedford Brand Colors -->
    <link href="css/russell-bedford-colors.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="assets/lib/datatables/css/dataTables.bootstrap4.min.css">
    <!-- Buttons CSS -->
    <link rel="stylesheet" href="assets/lib/datatables/css/buttons.bootstrap4.min.css">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include 'components/sidebar-dynamic.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Ver Registros de Actividades</h1>
                            <a href="<?=SidebarNavigation::dashboardForRole($user_role)?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver al Dashboard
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
                                        <a href="<?= ActividadRoutes::registros(true) ?>" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Limpiar
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-exclamation-triangle"></i> Cargas horarias superpuestas</h6>
                            <span class="badge badge-warning"><?= count($solapamientos) ?> detectadas</span>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Informe de solo lectura: identifica registros del mismo usuario y fecha cuyos horarios se superponen.</p>
                            <?php if (empty($solapamientos)): ?>
                                <div class="alert alert-success mb-0"><i class="fas fa-check-circle"></i> No se encontraron superposiciones con los filtros seleccionados.</div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                                        <thead><tr><th>Fecha</th><th>Usuario</th><th>Registro A</th><th>Registro B</th></tr></thead>
                                        <tbody>
                                            <?php foreach ($solapamientos as $solapamiento): ?>
                                                <tr>
                                                    <td><?= htmlentities($solapamiento['fecha_actividad']) ?></td>
                                                    <td><?= htmlentities($solapamiento['usuario_nombre']) ?></td>
                                                    <td><?= htmlentities($solapamiento['hora_inicio_a'].' - '.$solapamiento['hora_fin_a']) ?><br><span class="badge badge-light"><?= htmlentities($solapamiento['tipo_a']) ?></span> <?= htmlentities($solapamiento['actividad_a']) ?><br><small class="text-muted">ID <?= (int)$solapamiento['registro_a_id'] ?></small></td>
                                                    <td><?= htmlentities($solapamiento['hora_inicio_b'].' - '.$solapamiento['hora_fin_b']) ?><br><span class="badge badge-light"><?= htmlentities($solapamiento['tipo_b']) ?></span> <?= htmlentities($solapamiento['actividad_b']) ?><br><small class="text-muted">ID <?= (int)$solapamiento['registro_b_id'] ?></small></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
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

            <!-- Footer -->
            <?php include 'components/footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">¿Listo para salir?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Selecciona "Cerrar Sesión" si estás listo para terminar tu sesión actual.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                        <a class="btn btn-primary" href="<?=AuthRoutes::logout()?>">Cerrar Sesión</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- DataTables JavaScript -->
    <script src="assets/lib/datatables/js/jquery.dataTables.min.js"></script>
    <script src="assets/lib/datatables/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/lib/datatables/js/dataTables.buttons.min.js"></script>
    <script src="assets/lib/datatables/js/buttons.bootstrap4.min.js"></script>
    <script src="assets/lib/jszip/jszip.min.js"></script>
    <script src="assets/lib/pdfmake/pdfmake.min.js"></script>
    <script src="assets/lib/pdfmake/vfs_fonts.js"></script>
    <script src="assets/lib/datatables/js/buttons.html5.min.js"></script>
    <script src="assets/lib/datatables/js/buttons.print.min.js"></script>
    <script src="assets/lib/datatables/js/buttons.colVis.min.js"></script>

    

<script src="assets/js/admin_registros.js"></script>
</body>

</html> 
