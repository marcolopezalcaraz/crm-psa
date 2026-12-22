<?php
include 'components/head.php';
?>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include 'components/sidebar-dynamic.php'; ?>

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
                        <h1 class="h3 mb-0 text-gray-800">Gestión de Clientes Potenciales</h1>
                        <a href="<?= ProspectoRoutes::nuevo() ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Agregar Prospecto
                        </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total Prospectos Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Prospectos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_prospectos ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Nuevos Prospectos Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Nuevos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $prospectos_nuevos ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-star fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contactados Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Contactados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $prospectos_contactados ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-phone fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Calificados Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Calificados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $prospectos_calificados ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Convertidos Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-secondary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                                Convertidos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $prospectos_convertidos ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Listado de Clientes Potenciales</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="prospectosTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>RUC</th>
                                                    <th>Nombre</th>
                                                    <th>Empresa</th>
                                                    <th>Email</th>
                                                    <th>Teléfono</th>
                                                    <th>Ciudad</th>
                                                    <th>Estado</th>
                                                    <th>Probabilidad</th>
                                                    <th>Valor Estimado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($prospectos as $prospecto): ?>
                                                    <tr>
                                                        <td><?= htmlentities($prospecto['ruc']) ?></td>
                                                        <td><?= htmlentities($prospecto['nombre']) ?></td>
                                                        <td><?= htmlentities($prospecto['empresa'] ?? '') ?></td>
                                                        <td><?= htmlentities($prospecto['email'] ?? '') ?></td>
                                                        <td><?= htmlentities($prospecto['telefono'] ?? '') ?></td>
                                                        <td><?= htmlentities($prospecto['ciudad'] ?? '') ?></td>
                                                        <td>
                                                            <?php
                                                            $estado_colors = [
                                                                'Nuevo' => 'badge badge-primary',
                                                                'Contactado' => 'badge badge-warning',
                                                                'Calificado' => 'badge badge-success',
                                                                'Descartado' => 'badge badge-danger',
                                                                'Convertido' => 'badge badge-info'
                                                            ];
                                                            $color = $estado_colors[$prospecto['estado']] ?? 'badge badge-secondary';
                                                            ?>
                                                            <span class="<?= $color ?>"><?= htmlentities($prospecto['estado']) ?></span>
                                                        </td>
                                                        <td><?= htmlentities($prospecto['probabilidad_conversion']) ?>%</td>
                                                        <td><?= number_format($prospecto['valor_estimado'] ?? 0, 0, ',', '.') ?> ₲</td>
                                                        <td>
                                                            <a href="<?= ProspectoRoutes::ver((int)$prospecto['id']) ?>" class="btn btn-sm btn-info" title="Ver detalles">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="<?= ProspectoRoutes::editar((int)$prospecto['id']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <?php if ($prospecto['estado'] !== 'Convertido'): ?>
                                                                <a href="<?= ProspectoRoutes::eliminar((int)$prospecto['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar este prospecto?')" title="Eliminar Prospecto">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            <?php else: ?>
                                                                <span class="btn btn-sm btn-secondary disabled" title="No se puede eliminar un prospecto convertido">
                                                                    <i class="fas fa-lock"></i>
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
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
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php include 'components/modals.php'; ?>

    <?php include 'components/scripts.php'; ?>

    <script src="assets/js/prospectos-dashboard.js"></script>

</body>

</html>
