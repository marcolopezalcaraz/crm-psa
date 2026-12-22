<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Eliminar Actividad CRM | Russell Bedford Paraguay</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="/assets/lib/fonts/local-fonts.css" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Russell Bedford Brand Colors -->
    <link href="css/russell-bedford-colors.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-admin.html'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= htmlentities(getUserName()) ?></span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="/perfil/admin">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mi Perfil
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cerrar Sesión
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Eliminar Actividad CRM</h1>
                        <a href="/actividades/crm" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver al Dashboard
                        </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-10 mx-auto">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-danger">Confirmar Eliminación</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <?php if ($mensaje_error): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <div class="alert alert-warning" role="alert">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <strong>¡Atención!</strong> Estás a punto de eliminar una actividad CRM. Esta acción no se puede deshacer.
                                    </div>

                                    <div class="card border-left-danger shadow h-100 py-2 mb-4">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                        Actividad a Eliminar</div>
                                                    <div class="h6 mb-0 font-weight-bold text-gray-800">
                                                        <?= htmlentities($actividad['tipo_actividad_nombre']) ?> - 
                                                        <?= htmlentities($actividad['cliente_nombre']) ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-trash fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tbody>
                                                <tr>
                                                    <th width="30%">Cliente:</th>
                                                    <td><?= htmlentities($actividad['cliente_nombre']) ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Usuario Asignado:</th>
                                                    <td><?= htmlentities($actividad['usuario_nombre'] ?: 'N/A') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Tipo de Actividad:</th>
                                                    <td><?= htmlentities($actividad['tipo_actividad_nombre']) ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Fecha y Hora:</th>
                                                    <td><?= date('Y-m-d H:i', strtotime($actividad['fecha_hora'])) ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Duración:</th>
                                                    <td><?= htmlentities($actividad['duracion'] ? $actividad['duracion'] . ' minutos' : 'N/A') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Notas:</th>
                                                    <td><?= htmlentities($actividad['notas'] ?: 'N/A') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Resultado:</th>
                                                    <td><?= htmlentities($actividad['resultado'] ?: 'N/A') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Próximo Paso:</th>
                                                    <td><?= htmlentities($actividad['proximo_paso'] ?: 'N/A') ?></td>
                                                </tr>
                                                <tr>
                                                    <th>Recordatorio:</th>
                                                    <td><?= htmlentities($actividad['recordatorio_fecha'] ? date('Y-m-d', strtotime($actividad['recordatorio_fecha'])) : 'N/A') ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <form action="/actividades/crm/eliminar?id=<?= $actividad_id ?>" method="POST">
                                        <div class="form-group">
                                            <button type="submit" name="confirmar_eliminacion" class="btn btn-danger btn-block" onclick="return confirm('¿Estás completamente seguro de que quieres eliminar esta actividad? Esta acción no se puede deshacer.')">
                                                <i class="fas fa-trash"></i> Confirmar Eliminación
                                            </button>
                                        </div>
                                    </form>

                                    <div class="form-group">
                                        <a href="/actividades/crm" class="btn btn-secondary btn-block">
                                            <i class="fas fa-times"></i> Cancelar
                                        </a>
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
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Russell Bedford Paraguay 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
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
                    <a class="btn btn-primary" href="/salir">Cerrar Sesión</a>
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
</body>
</html>
