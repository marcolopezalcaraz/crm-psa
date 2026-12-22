<!DOCTYPE html>
<html lang="es">

<?php include 'components/head.php'; ?>

<link rel="stylesheet" href="assets/css/calendario-actividades.css">

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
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
                        <h1 class="h3 mb-0 text-gray-800">Calendario de Actividades</h1>
                        <div>
                            <a href="<?=ActividadRoutes::registrar()?>" data-toggle="modal" data-target="#modalRegistroUnificado" class="btn-registro-unificado btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Registrar actividad</a>
                            <a href="<?= ActividadRoutes::perfil() ?>" class="btn btn-sm btn-outline-secondary shadow-sm ml-2">
                                <i class="fas fa-arrow-left fa-sm"></i> Volver al Dashboard
                            </a>
                        </div>
                    </div>

                    <!-- Calendario -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Mi Calendario de Actividades</h6>
                                </div>
                                <div class="card-body">
                                    <div id="calendar"></div>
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

    <!-- Modal para detalles del evento -->
    <div class="modal fade event-modal" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventModalLabel">Detalles de la Actividad</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="eventModalBody">
                    <!-- Contenido dinámico -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <?php include 'components/modals.php'; ?>

    <?php include 'components/scripts.php'; ?>

    <script type="application/json" id="calendario-config"><?= json_encode(['userId' => (int)$user_id]) ?></script>
<script src="assets/js/calendario-actividades.js"></script>

</body>
</html>
