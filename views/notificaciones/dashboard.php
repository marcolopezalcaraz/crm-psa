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
                        <h1 class="h3 mb-0 text-gray-800">Gestión de Notificaciones</h1>
                        <a href="<?=NotificationRoutes::configuracion()?>" class="btn btn-sm btn-primary"><i class="fas fa-cog mr-1"></i> Configuración</a>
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

                    <!-- Estadísticas Rápidas -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Notificaciones Hoy</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['total'] ?? 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-bell fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                No Leídas</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['no_leidas'] ?? 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-envelope fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Emails Enviados</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['emails_enviados'] ?? 0 ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-paper-plane fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Sistema Activo</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <i class="fas fa-check-circle text-success"></i>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-cog fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filtros -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" class="row">
                                <div class="col-md-2">
                                    <label for="tipo">Tipo</label>
                                    <select name="tipo" id="tipo" class="form-control">
                                        <option value="">Todos</option>
                                        <option value="recordatorio" <?= $filtro_tipo === 'recordatorio' ? 'selected' : '' ?>>Recordatorio</option>
                                        <option value="actividad_nueva" <?= $filtro_tipo === 'actividad_nueva' ? 'selected' : '' ?>>Actividad Nueva</option>
                                        <option value="actividad_editada" <?= $filtro_tipo === 'actividad_editada' ? 'selected' : '' ?>>Actividad Editada</option>
                                        <option value="actividad_eliminada" <?= $filtro_tipo === 'actividad_eliminada' ? 'selected' : '' ?>>Actividad Eliminada</option>
                                        <option value="sistema" <?= $filtro_tipo === 'sistema' ? 'selected' : '' ?>>Sistema</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="estado">Estado</label>
                                    <select name="estado" id="estado" class="form-control">
                                        <option value="">Todos</option>
                                        <option value="pendiente" <?= $filtro_estado === 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                        <option value="enviada" <?= $filtro_estado === 'enviada' ? 'selected' : '' ?>>Enviada</option>
                                        <option value="fallida" <?= $filtro_estado === 'fallida' ? 'selected' : '' ?>>Fallida</option>
                                        <option value="cancelada" <?= $filtro_estado === 'cancelada' ? 'selected' : '' ?>>Cancelada</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="usuario_id">Usuario</label>
                                    <select name="usuario_id" id="usuario_id" class="form-control">
                                        <option value="">Todos</option>
                                        <?php foreach ($usuarios as $usuario): ?>
                                            <option value="<?= $usuario['id'] ?>" <?= $filtro_usuario == $usuario['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($usuario['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="fecha_desde">Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= $filtro_fecha_desde ?>">
                                </div>
                                <div class="col-md-2">
                                    <label for="fecha_hasta">Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= $filtro_fecha_hasta ?>">
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i> Filtrar
                                        </button>
                                        <a href="<?=NotificationRoutes::dashboard()?>" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Limpiar
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Lista de Notificaciones -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Notificaciones</h6>
                        </div>
                        <div class="card-body">
                            <?php if (empty($notificaciones)): ?>
                                <div class="text-center text-muted">
                                    <i class="fas fa-bell-slash fa-3x mb-3"></i>
                                    <p>No hay notificaciones que coincidan con los filtros.</p>
                                </div>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="notificacionesTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Fecha</th>
                                                <th>Tipo</th>
                                                <th>Título</th>
                                                <th>Usuario</th>
                                                <th>Estado</th>
                                                <th>Leída</th>
                                                <th>Email</th>
                                                <th>Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($notificaciones as $notif): ?>
                                                <tr class="<?= !$notif['leida'] ? 'table-warning' : '' ?>">
                                                    <td><?= date('d/m/Y H:i', strtotime($notif['fecha_creacion'])) ?></td>
                                                    <td>
                                                        <span class="badge badge-<?=NotificationView::typeBadge((string)$notif['tipo'])?>">
                                                            <?= ucfirst($notif['tipo']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong><?= htmlentities($notif['titulo']) ?></strong>
                                                        <br>
                                                        <small class="text-muted"><?= htmlentities(substr($notif['mensaje'], 0, 100)) ?>...</small>
                                                    </td>
                                                    <td><?= htmlentities($notif['usuario_nombre']) ?></td>
                                                    <td>
                                                        <span class="badge badge-<?=NotificationView::statusBadge((string)$notif['estado'])?>">
                                                            <?= ucfirst($notif['estado']) ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php if ($notif['leida']): ?>
                                                            <span class="badge badge-success">
                                                                <i class="fas fa-check"></i> Leída
                                                            </span>
                                                            <br>
                                                            <small class="text-muted">
                                                                <?= date('d/m/Y H:i', strtotime($notif['fecha_lectura'])) ?>
                                                            </small>
                                                        <?php else: ?>
                                                            <span class="badge badge-warning">
                                                                <i class="fas fa-envelope"></i> No leída
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($notif['email_enviado']): ?>
                                                            <span class="badge badge-success">
                                                                <i class="fas fa-paper-plane"></i> Enviado
                                                            </span>
                                                            <br>
                                                            <small class="text-muted">
                                                                <?= date('d/m/Y H:i', strtotime($notif['fecha_email_enviado'])) ?>
                                                            </small>
                                                        <?php else: ?>
                                                            <span class="badge badge-secondary">
                                                                <i class="fas fa-clock"></i> Pendiente
                                                            </span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <?php if ($notif['url_destino']): ?>
                                                                <a href="<?= $notif['url_destino'] ?>" class="btn btn-sm btn-primary" title="Ver">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                            
                                                            <form method="POST" class="d-inline">
                                                                <input type="hidden" name="action" value="<?= $notif['leida'] ? 'marcar_no_leida' : 'marcar_leida' ?>">
                                                                <input type="hidden" name="notificacion_id" value="<?= $notif['id'] ?>">
                                                                <input type="hidden" name="user_id" value="<?= $notif['user_id'] ?>">
                                                                <button type="submit" class="btn btn-sm btn-<?= $notif['leida'] ? 'warning' : 'success' ?>" title="<?= $notif['leida'] ? 'Marcar como no leída' : 'Marcar como leída' ?>">
                                                                    <i class="fas fa-<?= $notif['leida'] ? 'envelope' : 'check' ?>"></i>
                                                                </button>
                                                            </form>
                                                            
                                                            <form method="POST" class="d-inline" data-confirm="¿Estás seguro de que quieres eliminar esta notificación?">
                                                                <input type="hidden" name="action" value="eliminar_notificacion">
                                                                <input type="hidden" name="notificacion_id" value="<?= $notif['id'] ?>">
                                                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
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
    <script src="assets/js/notificaciones-dashboard.js"></script>
</body>
</html>
