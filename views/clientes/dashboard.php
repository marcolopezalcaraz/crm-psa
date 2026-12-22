<?php include 'components/head.php'; ?>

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
                        <h1 class="h3 mb-0 text-gray-800">Gestión de Clientes</h1>
                        <a href="<?= ClienteRoutes::nuevo() ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Agregar Cliente
                        </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Clientes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Clientes Activos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $activos ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Clientes Inactivos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $inactivos ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Servicios</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $servicios ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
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
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Listado de Clientes</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Acciones:</div>
                                            <a class="dropdown-item" href="<?= ClienteRoutes::nuevo() ?>">Agregar Cliente</a>
                                            <a class="dropdown-item" href="<?=CatalogoRoutes::entes()?>">Gestionar Entes</a>
                                            <a class="dropdown-item" href="<?=CatalogoRoutes::rubros()?>">Gestionar Rubros</a>
                                            <a class="dropdown-item" href="#">Exportar Datos</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Configuración</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <?php if (isset($_GET['mensaje'])): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <?php
                                            $mensaje = $_GET['mensaje'];
                                            switch ($mensaje) {
                                                case 'insertado':
                                                    echo 'Cliente agregado exitosamente.';
                                                    break;
                                                case 'actualizado':
                                                    echo 'Cliente actualizado exitosamente.';
                                                    break;
                                                case 'archivado':
                                                    echo 'Cliente archivado. Su historial permanece disponible.';
                                                    break;
                                                case 'reactivado':
                                                    echo 'Cliente reactivado exitosamente.';
                                                    break;
                                                default:
                                                    echo 'Operación completada.';
                                            }
                                            ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped" id="verClientes" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>RUC</th>
                                                    <th>Cliente</th>
                                                    <th>Teléfono</th>
                                                    <th>Email</th>
                                                    <th>Ciudad</th>
                                                    <th>Ente</th>
                                                    <th>Rubro</th>
                                                    <th>Contacto</th>
                                                    <th>Servicio</th>
                                                    <th>Gerente</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($clientes as $n => $row): ?>
                                                <tr>
                                                    <td><?= $n + 1 ?></td>
                                                    <td><?= htmlentities($row['ruc']) ?></td>
                                                    <td><a href="#" class="ver-detalle-cliente" data-id="<?= (int)$row['id'] ?>"><?= htmlentities($row['nombre']) ?></a></td>
                                                    <td><?= htmlentities($row['telefono'] ?? '') ?></td>
                                                    <td><?= htmlentities($row['email'] ?? '') ?></td>
                                                    <td><?= htmlentities($row['ciudad_nombre'] ?? '') ?></td>
                                                    <td><?= htmlentities($row['ente_nombre'] ?? 'Sin ente') ?></td>
                                                    <td><?= htmlentities($row['rubro_nombre'] ?? 'Sin rubro') ?></td>
                                                    <td><?= htmlentities($row['contacto'] ?? '') ?></td>
                                                    <td><?= htmlentities($row['servicios_nombres'] ?? 'Sin servicios') ?></td>
                                                    <td><?= htmlentities($row['gerente_nombre'] ?? 'Sin responsable') ?></td>
                                                    <td><span class="badge <?= $row['estado']==='Activo'?'badge-success':'badge-danger' ?>"><?= htmlentities($row['estado']) ?></span></td>
                                                    <td class="d-flex">
                                                        <a href="<?= ClienteRoutes::editar((int)$row['id']) ?>" class="btn btn-sm btn-warning mr-1"><i class="fas fa-edit"></i></a>
                                                        <form method="POST" action="<?= ClienteRoutes::estado() ?>" onsubmit="return confirm('<?= $row['estado']==='Activo' ? '¿Archivar este cliente? No aparecerá en nuevas operaciones, pero conservará todo su historial.' : '¿Reactivar este cliente?' ?>');">
                                                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                                            <input type="hidden" name="accion" value="<?= $row['estado']==='Activo' ? 'archivar' : 'reactivar' ?>">
                                                            <button type="submit" class="btn btn-sm <?= $row['estado']==='Activo' ? 'btn-secondary' : 'btn-success' ?>" title="<?= $row['estado']==='Activo' ? 'Archivar cliente' : 'Reactivar cliente' ?>"><i class="fas <?= $row['estado']==='Activo' ? 'fa-archive' : 'fa-undo' ?>"></i></button>
                                                        </form>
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

    <!-- Modal Detalle Cliente -->
    <div class="modal fade" id="modalDetalleCliente" tabindex="-1" role="dialog" aria-labelledby="modalDetalleClienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalDetalleClienteLabel">Detalle del Cliente</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="detalleClienteBody">
                    <div class="text-center text-secondary"><i class="fas fa-spinner fa-spin"></i> Cargando...</div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/scripts.php'; ?>


    <script src="assets/js/clientes-dashboard.js"></script>

</body>

</html>
