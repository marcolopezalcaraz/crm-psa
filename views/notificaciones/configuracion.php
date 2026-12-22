<!DOCTYPE html>
<html lang="es">

<?php include 'components/head.php'; ?>

<body id="page-top">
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
                        <h1 class="h3 mb-0 text-gray-800">Configuración de Notificaciones</h1>
                        <a href="<?=NotificationRoutes::dashboard()?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Notificaciones</a>
                    </div>

                    <!-- Mensajes -->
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

                    <!-- Configuración -->
                    <div class="row">
                        <div class="col-xl-8 col-lg-10 mx-auto">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Preferencias de Notificaciones</h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h5 class="text-primary mb-3">Tipos de Notificación</h5>
                                                
                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="email_activo" name="email_activo" 
                                                               <?= $configuracion['email_activo'] ? 'checked' : '' ?>>
                                                        <label class="custom-control-label" for="email_activo">
                                                            <i class="fas fa-envelope text-primary"></i> Notificaciones por Email
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="dashboard_activo" name="dashboard_activo" 
                                                               <?= $configuracion['dashboard_activo'] ? 'checked' : '' ?>>
                                                        <label class="custom-control-label" for="dashboard_activo">
                                                            <i class="fas fa-bell text-warning"></i> Notificaciones en Dashboard
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="recordatorios_activo" name="recordatorios_activo" 
                                                               <?= $configuracion['recordatorios_activo'] ? 'checked' : '' ?>>
                                                        <label class="custom-control-label" for="recordatorios_activo">
                                                            <i class="fas fa-clock text-info"></i> Recordatorios de Actividades
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="actividades_activo" name="actividades_activo" 
                                                               <?= $configuracion['actividades_activo'] ? 'checked' : '' ?>>
                                                        <label class="custom-control-label" for="actividades_activo">
                                                            <i class="fas fa-tasks text-success"></i> Cambios en Actividades
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="sistema_activo" name="sistema_activo" 
                                                               <?= $configuracion['sistema_activo'] ? 'checked' : '' ?>>
                                                        <label class="custom-control-label" for="sistema_activo">
                                                            <i class="fas fa-cog text-secondary"></i> Notificaciones del Sistema
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <h5 class="text-primary mb-3">Configuración de Emails</h5>
                                                
                                                <div class="form-group">
                                                    <label for="frecuencia_email">Frecuencia de Emails</label>
                                                    <select name="frecuencia_email" id="frecuencia_email" class="form-control">
                                                        <option value="inmediato" <?= $configuracion['frecuencia_email'] === 'inmediato' ? 'selected' : '' ?>>
                                                            Inmediato (en tiempo real)
                                                        </option>
                                                        <option value="diario" <?= $configuracion['frecuencia_email'] === 'diario' ? 'selected' : '' ?>>
                                                            Resumen Diario
                                                        </option>
                                                        <option value="semanal" <?= $configuracion['frecuencia_email'] === 'semanal' ? 'selected' : '' ?>>
                                                            Resumen Semanal
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="form-group <?=$configuracion['frecuencia_email']==='diario'?'':'d-none'?>" id="hora_diario_group">
                                                    <label for="hora_email_diario">Hora del Resumen Diario</label>
                                                    <input type="time" name="hora_email_diario" id="hora_email_diario" 
                                                           class="form-control" value="<?= $configuracion['hora_email_diario'] ?>">
                                                </div>

                                                <div class="form-group <?=$configuracion['frecuencia_email']==='semanal'?'':'d-none'?>" id="dia_semanal_group">
                                                    <label for="dia_email_semanal">Día del Resumen Semanal</label>
                                                    <select name="dia_email_semanal" id="dia_email_semanal" class="form-control">
                                                        <option value="lunes" <?= $configuracion['dia_email_semanal'] === 'lunes' ? 'selected' : '' ?>>Lunes</option>
                                                        <option value="martes" <?= $configuracion['dia_email_semanal'] === 'martes' ? 'selected' : '' ?>>Martes</option>
                                                        <option value="miercoles" <?= $configuracion['dia_email_semanal'] === 'miercoles' ? 'selected' : '' ?>>Miércoles</option>
                                                        <option value="jueves" <?= $configuracion['dia_email_semanal'] === 'jueves' ? 'selected' : '' ?>>Jueves</option>
                                                        <option value="viernes" <?= $configuracion['dia_email_semanal'] === 'viernes' ? 'selected' : '' ?>>Viernes</option>
                                                        <option value="sabado" <?= $configuracion['dia_email_semanal'] === 'sabado' ? 'selected' : '' ?>>Sábado</option>
                                                        <option value="domingo" <?= $configuracion['dia_email_semanal'] === 'domingo' ? 'selected' : '' ?>>Domingo</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-save"></i> Guardar Configuración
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

            <?php include 'components/footer.php'; ?>
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>
    <script src="assets/js/notificaciones-configuracion.js"></script>
</body>
</html> 
