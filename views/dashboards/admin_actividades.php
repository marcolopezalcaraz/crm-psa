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

    <title>Registrar Actividad | Russell Bedford Paraguay</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="/assets/lib/fonts/local-fonts.css"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Russell Bedford Brand Colors -->
    <link href="css/russell-bedford-colors.css" rel="stylesheet">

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
                        <h1 class="h3 mb-0 text-gray-800">Gestión de Actividades CRM</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Formulario de Actividad -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Nueva Actividad CRM</h6>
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

                                    <form action="<?=ActividadRoutes::crm()?>" method="POST">
                                        <div class="form-group">
                                            <label for="cliente_id" class="font-weight-bold text-primary">Cliente *</label>
                                            <select name="cliente_id" id="cliente_id" class="form-control" required>
                                                <option value="">Seleccione un cliente</option>
                                                <?php foreach ($clientes as $cliente): ?>
                                                    <option value="<?= $cliente['id'] ?>"><?= htmlentities($cliente['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="user_id" class="font-weight-bold text-primary">Usuario Asignado</label>
                                            <select name="user_id" id="user_id" class="form-control">
                                                <option value="">Seleccione un usuario</option>
                                                <?php foreach ($usuarios as $usuario): ?>
                                                    <option value="<?= $usuario['id'] ?>"><?= htmlentities($usuario['name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="tipo_actividad_id" class="font-weight-bold text-primary">Tipo de Actividad *</label>
                                            <select name="tipo_actividad_id" id="tipo_actividad_id" class="form-control" required>
                                                <option value="">Seleccione un tipo de actividad</option>
                                                <?php foreach ($tipos_actividad as $tipo): ?>
                                                    <option value="<?= $tipo['id'] ?>"><?= htmlentities($tipo['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="fecha_hora" class="font-weight-bold text-primary">Fecha y Hora *</label>
                                            <input type="datetime-local" name="fecha_hora" id="fecha_hora" class="form-control" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="duracion" class="font-weight-bold text-primary">Duración (minutos)</label>
                                            <input type="number" name="duracion" id="duracion" class="form-control" min="0">
                                        </div>

                                        <div class="form-group">
                                            <label for="notas" class="font-weight-bold text-primary">Notas</label>
                                            <textarea name="notas" id="notas" class="form-control" rows="3" 
                                                      placeholder="Notas adicionales sobre la actividad..."></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="resultado" class="font-weight-bold text-primary">Resultado</label>
                                            <textarea name="resultado" id="resultado" class="form-control" rows="3" 
                                                      placeholder="Resultado de la actividad..."></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="proximo_paso" class="font-weight-bold text-primary">Próximo Paso</label>
                                            <textarea name="proximo_paso" id="proximo_paso" class="form-control" rows="3" 
                                                      placeholder="Próximo paso a seguir..."></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="recordatorio_fecha" class="font-weight-bold text-primary">Recordatorio para</label>
                                            <input type="date" name="recordatorio_fecha" id="recordatorio_fecha" class="form-control">
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-save"></i> Registrar Actividad CRM
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Información y Estadísticas -->
                        <div class="col-xl-8 col-lg-7">
                            
                            <!-- Información del Día -->
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Información del Día</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5 class="text-primary"><?= date('l, j \d\e F Y', strtotime($hoy)) ?></h5>
                                            <p class="text-muted">Fecha actual para registro de actividades</p>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-right">
                                                <h4 class="text-success"><?= date('H:i') ?></h4>
                                                <p class="text-muted">Hora actual</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Todas las Actividades CRM -->
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Todas las Actividades CRM</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">

                                    <?php if (empty($actividades_crm)): ?>
                                        <div class="text-center text-muted">
                                            <i class="fas fa-info-circle fa-2x mb-3"></i>
                                            <p>No hay actividades CRM registradas.</p>
                                            <p>¡Comienza registrando la primera actividad CRM!</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" width="100%" cellspacing="0">
                                                <thead>
                                                    <tr>
                                                        <th>Fecha y Hora</th>
                                                        <th>Cliente</th>
                                                        <th>Usuario</th>
                                                        <th>Tipo de Actividad</th>
                                                        <th>Duración</th>
                                                        <th>Notas</th>
                                                        <th>Resultado</th>
                                                        <th>Próximo Paso</th>
                                                        <th>Recordatorio</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($actividades_crm as $actividad): ?>
                                                        <tr>
                                                            <td>
                                                                <strong><?= date('Y-m-d H:i', strtotime($actividad['fecha_hora'])) ?></strong>
                                                            </td>
                                                            <td><?= htmlentities($actividad['cliente_nombre']) ?></td>
                                                            <td><?= htmlentities($actividad['usuario_nombre'] ?: 'N/A') ?></td>
                                                            <td><?= htmlentities($actividad['tipo_actividad_nombre']) ?></td>
                                                            <td><?= htmlentities($actividad['duracion'] ? $actividad['duracion'] . ' min' : 'N/A') ?></td>
                                                            <td><?= htmlentities($actividad['notas'] ?: 'N/A') ?></td>
                                                            <td><?= htmlentities($actividad['resultado'] ?: 'N/A') ?></td>
                                                            <td><?= htmlentities($actividad['proximo_paso'] ?: 'N/A') ?></td>
                                                            <td><?= htmlentities($actividad['recordatorio_fecha'] ? date('Y-m-d', strtotime($actividad['recordatorio_fecha'])) : 'N/A') ?></td>
                                                            <td>
                                                                <a href="<?=ActividadRoutes::crmEditar((int)$actividad['id'])?>" class="btn btn-sm btn-primary">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <a href="<?=ActividadRoutes::crmEliminar((int)$actividad['id'])?>" class="btn btn-sm btn-danger">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Estadísticas Rápidas -->
                            <div class="row">
                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                        Total Actividades CRM</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($actividades_crm) ?></div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card border-left-success shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                        Horas Totales CRM</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                        <?php
                                                        $total_horas_crm = 0;
                                                        foreach ($actividades_crm as $actividad) {
                                                            $total_horas_crm += ($actividad['duracion'] ?: 0);
                                                        }
                                                        echo round($total_horas_crm / 60, 1); // Convertir minutos a horas
                                                        ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-md-6 mb-4">
                                    <div class="card border-left-info shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                        Clientes Únicos CRM</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                        <?= count(array_unique(array_column($actividades_crm, 'cliente_nombre'))) ?>
                                                    </div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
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

    

<script src="assets/js/admin_actividades.js"></script>
</body>

</html> 
