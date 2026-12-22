<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Editar Actividad CRM | Russell Bedford Paraguay</title>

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
                        <h1 class="h3 mb-0 text-gray-800">Editar Actividad CRM</h1>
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
                                    <h6 class="m-0 font-weight-bold text-primary">Editar Actividad CRM</h6>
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

                                    <?php if ($mensaje_exito): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje_exito) ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <form action="/actividades/crm/editar?id=<?= $actividad_id ?>" method="POST">
                                        <div class="form-group">
                                            <label for="cliente_id" class="font-weight-bold text-primary">Cliente *</label>
                                            <select name="cliente_id" id="cliente_id" class="form-control" required>
                                                <option value="">Seleccione un cliente</option>
                                                <?php foreach ($clientes as $cliente): ?>
                                                    <option value="<?= $cliente['id'] ?>" <?= ($actividad['cliente_id'] == $cliente['id']) ? 'selected' : '' ?>>
                                                        <?= htmlentities($cliente['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="user_id" class="font-weight-bold text-primary">Usuario Asignado</label>
                                            <select name="user_id" id="user_id" class="form-control">
                                                <option value="">Seleccione un usuario</option>
                                                <?php foreach ($usuarios as $usuario): ?>
                                                    <option value="<?= $usuario['id'] ?>" <?= ($actividad['user_id'] == $usuario['id']) ? 'selected' : '' ?>>
                                                        <?= htmlentities($usuario['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="tipo_actividad_id" class="font-weight-bold text-primary">Tipo de Actividad *</label>
                                            <select name="tipo_actividad_id" id="tipo_actividad_id" class="form-control" required>
                                                <option value="">Seleccione un tipo de actividad</option>
                                                <?php foreach ($tipos_actividad as $tipo): ?>
                                                    <option value="<?= $tipo['id'] ?>" <?= ($actividad['tipo_actividad_id'] == $tipo['id']) ? 'selected' : '' ?>>
                                                        <?= htmlentities($tipo['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="fecha_hora" class="font-weight-bold text-primary">Fecha y Hora *</label>
                                            <input type="datetime-local" name="fecha_hora" id="fecha_hora" class="form-control" 
                                                   value="<?= date('Y-m-d\TH:i', strtotime($actividad['fecha_hora'])) ?>" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="duracion" class="font-weight-bold text-primary">Duración (minutos)</label>
                                            <input type="number" name="duracion" id="duracion" class="form-control" min="0" 
                                                   value="<?= htmlentities($actividad['duracion'] ?: '') ?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="notas" class="font-weight-bold text-primary">Notas</label>
                                            <textarea name="notas" id="notas" class="form-control" rows="3" 
                                                      placeholder="Notas adicionales sobre la actividad..."><?= htmlentities($actividad['notas'] ?: '') ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="resultado" class="font-weight-bold text-primary">Resultado</label>
                                            <textarea name="resultado" id="resultado" class="form-control" rows="3" 
                                                      placeholder="Resultado de la actividad..."><?= htmlentities($actividad['resultado'] ?: '') ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="proximo_paso" class="font-weight-bold text-primary">Próximo Paso</label>
                                            <textarea name="proximo_paso" id="proximo_paso" class="form-control" rows="3" 
                                                      placeholder="Próximo paso a seguir..."><?= htmlentities($actividad['proximo_paso'] ?: '') ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="recordatorio_fecha" class="font-weight-bold text-primary">Recordatorio para</label>
                                            <input type="date" name="recordatorio_fecha" id="recordatorio_fecha" class="form-control" 
                                                   value="<?= htmlentities($actividad['recordatorio_fecha'] ?: '') ?>">
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-save"></i> Actualizar Actividad CRM
                                            </button>
                                        </div>
                                    </form>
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
