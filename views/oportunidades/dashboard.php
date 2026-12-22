<?php
function oportunidades_dashboard_celda_documento($doc_id, $nombre) {
    $doc_id = (int) $doc_id;
    if ($doc_id < 1) { echo '<span class="text-muted">—</span>'; return; }
    $nombre = trim((string) $nombre) !== '' ? trim((string) $nombre) : 'Documento';
    $trunc = function_exists('mb_strlen') && mb_strlen($nombre) > 42 ? mb_substr($nombre, 0, 39) . '…' : (strlen($nombre) > 42 ? substr($nombre, 0, 39) . '…' : $nombre);
    $url = OportunidadRoutes::documento($doc_id, true); ?>
    <a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-primary" title="Ver documento: <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"><i class="fas fa-paperclip mr-1"></i><?= htmlentities($trunc) ?></a>
<?php }
include 'components/head.php'; ?>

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
                        <h1 class="h3 mb-0 text-gray-800">Gestión de Oportunidades</h1>
                        <div>
                            <a href="<?= OportunidadRoutes::propuestas() ?>" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm mr-2">
                                <i class="fas fa-file-alt fa-sm"></i> Propuestas
                            </a>
                            <a href="<?= OportunidadRoutes::nueva() ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                                <i class="fas fa-plus fa-sm text-white-50"></i> Nueva Oportunidad
                            </a>
                        </div>
                    </div>

                    <!-- Mensajes de éxito y error -->
                    <?php if (isset($_GET['mensaje'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> 
                            <?php 
                            $mensaje = $_GET['mensaje'];
                            if ($mensaje === 'oportunidad_agregada') {
                                echo 'Oportunidad agregada exitosamente.';
                            } elseif ($mensaje === 'oportunidad_actualizada') {
                                echo 'Oportunidad actualizada exitosamente.';
                            } elseif ($mensaje === 'oportunidad_eliminada') {
                                $nombre = $_GET['nombre'] ?? 'Oportunidad';
                                echo 'Oportunidad "' . htmlspecialchars($nombre) . '" eliminada exitosamente.';
                            } elseif ($mensaje === 'prospecto_convertido') {
                                $cliente = $_GET['cliente'] ?? 'Prospecto';
                                echo 'Prospecto "' . htmlspecialchars($cliente) . '" convertido a cliente exitosamente.';
                            }
                            ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> Error: <?php echo htmlspecialchars($_GET['error']); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total Oportunidades Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Oportunidades</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_oportunidades ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Oportunidades Abiertas Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Abiertas</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $oportunidades_abiertas ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Oportunidades Ganadas Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Ganadas</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $oportunidades_ganadas ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-trophy fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Oportunidades Perdidas Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Perdidas</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $oportunidades_perdidas ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Total Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Valor Total</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($valor_total, 0, ',', '.') ?> ₲</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tasa de Conversión Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Tasa Conversión</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $tasa_conversion ?>%</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-percentage fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Promedio Card -->
                        <div class="col-xl-2 col-lg-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Valor Promedio</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($valor_promedio, 0, ',', '.') ?> ₲</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-bar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notificaciones de Oportunidades por Vencer -->
                    <?php if (!empty($oportunidades_por_vencer)): ?>
                    <div class="row">
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4 border-left-warning">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-warning">
                                        <i class="fas fa-exclamation-triangle"></i> Oportunidades por Vencer (Próximos 7 días)
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered" id="oportunidadesPorVencerTable" width="100%">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Oportunidad</th>
                                                    <th>Cliente/Prospecto</th>
                                                    <th>Etapa</th>
                                                    <th>Valor</th>
                                                    <th>Responsable</th>
                                                    <th>Fecha Cierre</th>
                                                    <th>Días Restantes</th>
                                                    <th>Documento adjunto</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($oportunidades_por_vencer as $oportunidad): ?>
                                                <tr class="<?= $oportunidad['dias_restantes'] <= 3 ? 'table-danger' : 'table-warning' ?>">
                                                    <td>
                                                        <strong><?= htmlentities($oportunidad['titulo']) ?></strong>
                                                        <?php if ($oportunidad['dias_restantes'] <= 3): ?>
                                                            <span class="badge badge-danger ml-2">¡URGENTE!</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($oportunidad['cliente_nombre']): ?>
                                                            <strong>Cliente:</strong> <?= htmlentities($oportunidad['cliente_nombre']) ?>
                                                        <?php else: ?>
                                                            <strong>Prospecto:</strong> <?= htmlentities($oportunidad['prospecto_nombre']) ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-<?= $oportunidad['etapa'] === 'Negociación' ? 'primary' : 'info' ?>">
                                                            <?= htmlentities($oportunidad['etapa']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= number_format($oportunidad['valor_propuesto'] ?? 0, 0, ',', '.') ?> ₲</td>
                                                    <td><?= htmlentities($oportunidad['responsable_nombre'] ?? 'Sin asignar') ?></td>
                                                    <td><?= htmlentities($oportunidad['fecha_cierre_estimada']) ?></td>
                                                    <td>
                                                        <span class="badge badge-<?= $oportunidad['dias_restantes'] <= 3 ? 'danger' : 'warning' ?>">
                                                            <?= $oportunidad['dias_restantes'] ?> días
                                                        </span>
                                                    </td>
                                                    <td><?php oportunidades_dashboard_celda_documento($oportunidad['ultimo_documento_id'] ?? null, $oportunidad['ultimo_documento_nombre'] ?? ''); ?></td>
                                                    <td>
                                                        <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> Editar
                                                        </a>
                                                        <?php if ($puede_enviar_doc_oportunidad): ?>
                                                            <?php if (!empty($oportunidad['ultimo_documento_id'])): ?>
                                                                <?php $cc_envio_op = $oportunidad['cc_envio_sugerido'] ?? ''; ?>
                                                                <button type="button" class="btn btn-sm btn-success js-dashboard-abrir-email-doc" title="Enviar último documento por correo"
                                                                        data-oportunidad-id="<?= (int) $oportunidad['id'] ?>"
                                                                        data-documento-id="<?= (int) $oportunidad['ultimo_documento_id'] ?>"
                                                                        data-titulo="<?= htmlentities($oportunidad['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-email-sugerido="<?= htmlentities($email_para_envio_doc_oportunidad, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-cc-contacto="<?= htmlentities($cc_envio_op, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-nombre-documento="<?= htmlentities($oportunidad['ultimo_documento_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                                    <i class="fas fa-envelope"></i>
                                                                </button>
                                                            <?php else: ?>
                                                                <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Subí un documento en Editar para enviar por correo">
                                                                    <i class="fas fa-envelope"></i>
                                                                </a>
                                                            <?php endif; ?>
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
                    <?php endif; ?>

                    <!-- Content Row - Análisis y Gráficos -->
                    <div class="row">

                        <!-- Pipeline de Ventas -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-chart-bar"></i> Pipeline de Ventas
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Etapa</th>
                                                    <th>Cantidad</th>
                                                    <th>Valor Total</th>
                                                    <th>% del Pipeline</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pipeline_ventas as $etapa): ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge badge-<?= $etapa['etapa'] === 'Cerrado Ganado' ? 'success' : ($etapa['etapa'] === 'Prospección' ? 'secondary' : 'info') ?>">
                                                            <?= htmlentities($etapa['etapa']) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= $etapa['cantidad'] ?></td>
                                                    <td><?= number_format($etapa['valor_total'] ?? 0, 0, ',', '.') ?> ₲</td>
                                                    <td>
                                                        <?php 
                                                        $porcentaje = $valor_total > 0 ? round(($etapa['valor_total'] / $valor_total) * 100, 1) : 0;
                                                        echo $porcentaje . '%';
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Oportunidades por Fuente -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-chart-pie"></i> Oportunidades por Fuente
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Fuente</th>
                                                    <th>Cantidad</th>
                                                    <th>Valor Total</th>
                                                    <th>Valor Promedio</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($oportunidades_por_fuente as $fuente): ?>
                                                <tr>
                                                    <td><?= htmlentities($fuente['fuente_oportunidad']) ?></td>
                                                    <td><?= $fuente['cantidad'] ?></td>
                                                    <td><?= number_format($fuente['valor_total'] ?? 0, 0, ',', '.') ?> ₲</td>
                                                    <td>
                                                        <?= number_format(($fuente['valor_total'] ?? 0) / $fuente['cantidad'], 0, ',', '.') ?> ₲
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

                    <!-- Content Row - Responsables -->
                    <div class="row">
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-users"></i> Rendimiento por Responsable
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Responsable</th>
                                                    <th>Oportunidades</th>
                                                    <th>Valor Total</th>
                                                    <th>Ganadas</th>
                                                    <th>Tasa de Éxito</th>
                                                    <th>Valor Promedio</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($oportunidades_por_responsable as $responsable): ?>
                                                <tr>
                                                    <td><?= htmlentities($responsable['responsable'] ?? 'Sin asignar') ?></td>
                                                    <td><?= $responsable['cantidad'] ?></td>
                                                    <td><?= number_format($responsable['valor_total'] ?? 0, 0, ',', '.') ?> ₲</td>
                                                    <td><?= $responsable['ganadas'] ?></td>
                                                    <td>
                                                        <?php 
                                                        $tasa_exito = $responsable['cantidad'] > 0 ? round(($responsable['ganadas'] / $responsable['cantidad']) * 100, 1) : 0;
                                                        echo $tasa_exito . '%';
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?= number_format(($responsable['valor_total'] ?? 0) / $responsable['cantidad'], 0, ',', '.') ?> ₲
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

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Listado de Oportunidades</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="oportunidadesTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Título</th>
                                                    <th>Cliente/Prospecto</th>
                                                    <th>Etapa</th>
                                                    <th>Probabilidad</th>
                                                    <th>Valor Estimado</th>
                                                    <th>Horas Presup.</th>
                                                    <th>Fecha Cierre</th>
                                                    <th>Responsable</th>
                                                    <th>Prioridad</th>
                                                    <th>Documento adjunto</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($oportunidades as $oportunidad): ?>
                                                    <tr>
                                                        <td><?= htmlentities($oportunidad['titulo']) ?></td>
                                                        <td>
                                                            <?php if ($oportunidad['cliente_nombre']): ?>
                                                                <strong>Cliente:</strong> <?= htmlentities($oportunidad['cliente_nombre']) ?>
                                                            <?php else: ?>
                                                                <strong>Prospecto:</strong> <?= htmlentities($oportunidad['prospecto_nombre']) ?>
                                                                <?php if ($oportunidad['prospecto_empresa']): ?>
                                                                    <br><small><?= htmlentities($oportunidad['prospecto_empresa']) ?></small>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $etapa_colors = [
                                                                'Prospección' => 'badge badge-secondary',
                                                                'Calificación' => 'badge badge-info',
                                                                'Propuesta' => 'badge badge-warning',
                                                                'Negociación' => 'badge badge-primary',
                                                                'Cerrado Ganado' => 'badge badge-success',
                                                                'Cerrado Perdido' => 'badge badge-danger'
                                                            ];
                                                            $color = $etapa_colors[$oportunidad['etapa']] ?? 'badge badge-secondary';
                                                            ?>
                                                            <span class="<?= $color ?>"><?= htmlentities($oportunidad['etapa']) ?></span>
                                                        </td>
                                                        <td><?= htmlentities($oportunidad['probabilidad']) ?>%</td>
                                                        <td><?= number_format($oportunidad['valor_propuesto'] ?? 0, 0, ',', '.') ?> ₲</td>
                                                        <td><?= $oportunidad['horas_presupuestadas'] ? number_format($oportunidad['horas_presupuestadas'], 1) . ' h' : '-' ?></td>
                                                        <td><?= htmlentities($oportunidad['fecha_cierre_estimada'] ?? '') ?></td>
                                                        <td><?= htmlentities($oportunidad['responsable_nombre'] ?? '') ?></td>
                                                        <td>
                                                            <?php
                                                            $prioridad_colors = [
                                                                'Baja' => 'badge badge-success',
                                                                'Media' => 'badge badge-warning',
                                                                'Alta' => 'badge badge-danger',
                                                                'Crítica' => 'badge badge-dark'
                                                            ];
                                                            $color = $prioridad_colors[$oportunidad['prioridad']] ?? 'badge badge-secondary';
                                                            ?>
                                                            <span class="<?= $color ?>"><?= htmlentities($oportunidad['prioridad']) ?></span>
                                                        </td>
                                                        <td><?php oportunidades_dashboard_celda_documento($oportunidad['ultimo_documento_id'] ?? null, $oportunidad['ultimo_documento_nombre'] ?? ''); ?></td>
                                                        <td>
                                                            <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <?php if ($puede_enviar_doc_oportunidad): ?>
                                                                <?php if (!empty($oportunidad['ultimo_documento_id'])): ?>
                                                                    <?php $cc_envio_op = $oportunidad['cc_envio_sugerido'] ?? ''; ?>
                                                                    <button type="button" class="btn btn-sm btn-success js-dashboard-abrir-email-doc" title="Enviar último documento por correo"
                                                                            data-oportunidad-id="<?= (int) $oportunidad['id'] ?>"
                                                                            data-documento-id="<?= (int) $oportunidad['ultimo_documento_id'] ?>"
                                                                            data-titulo="<?= htmlentities($oportunidad['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                                            data-email-sugerido="<?= htmlentities($email_para_envio_doc_oportunidad, ENT_QUOTES, 'UTF-8') ?>"
                                                                            data-cc-contacto="<?= htmlentities($cc_envio_op, ENT_QUOTES, 'UTF-8') ?>"
                                                                            data-nombre-documento="<?= htmlentities($oportunidad['ultimo_documento_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                                        <i class="fas fa-envelope"></i>
                                                                    </button>
                                                                <?php else: ?>
                                                                    <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Subí un documento en Editar para enviar por correo">
                                                                        <i class="fas fa-envelope"></i>
                                                                    </a>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                            <?php if ($oportunidad['etapa'] === 'Cerrado Ganado'): ?>
                                                                <?php if (!empty($oportunidad['cliente_id'])): ?>
<a href="<?=ContratoRoutes::nuevo(['oportunidad_id'=>(int)$oportunidad['id']])?>" class="btn btn-sm btn-info" title="Crear contrato">
                                                                        <i class="fas fa-file-contract"></i>
                                                                    </a>
                                                                <?php elseif (!empty($oportunidad['cliente_potencial_id'])): ?>
                                                                    <button type="button" class="btn btn-sm btn-success js-resumen-conversion" data-oportunidad-id="<?= (int) $oportunidad['id'] ?>" title="Convertir prospecto a cliente"><i class="fas fa-exchange-alt"></i></button>
                                                                    <span class="btn btn-sm btn-secondary disabled" title="Primero convierta el prospecto a cliente">
                                                                        <i class="fas fa-file-contract"></i>
                                                                    </span>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                            <?php if ($oportunidad['etapa'] !== 'Cerrado Ganado' && $oportunidad['etapa'] !== 'Cerrado Perdido'): ?>
                                                                <form action="<?= OportunidadRoutes::eliminar() ?>" method="POST" class="d-inline" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta oportunidad?')">
                                                                    <input type="hidden" name="id" value="<?= (int) $oportunidad['id'] ?>">
                                                                    <button type="submit" class="btn btn-sm btn-danger" title="Eliminar Oportunidad"><i class="fas fa-trash"></i></button>
                                                                </form>
                                                            <?php else: ?>
                                                                <span class="btn btn-sm btn-secondary disabled" title="No se puede eliminar una oportunidad cerrada">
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

    <?php if ($puede_enviar_doc_oportunidad): ?>
    <!-- Modal: enviar documento por correo (listado dashboard) -->
    <div class="modal fade" id="modalEnviarDocumentoEmail" tabindex="-1" role="dialog" aria-labelledby="modalEnviarDocumentoEmailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalEnviarDocumentoEmailLabel"><i class="fas fa-envelope text-success"></i> Enviar documento por correo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Se envía el <strong>último documento subido</strong> a la oportunidad. El correo sale desde la cuenta corporativa y queda registrado en el historial.</p>
                    <div class="form-group">
                        <label for="env_doc_para">Para <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="env_doc_para" required placeholder="contacto2@example.invalid">
                    </div>
                    <div class="form-group">
                        <label for="env_doc_cc">Con copia (CC)</label>
                        <input type="text" class="form-control" id="env_doc_cc" placeholder="correo1@ejemplo.com, correo2@ejemplo.com">
                        <small class="form-text text-muted">Se completan con los correos de los contactos del cliente o prospecto (editable).</small>
                    </div>
                    <div class="form-group">
                        <label for="env_doc_asunto">Asunto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="env_doc_asunto" required>
                    </div>
                    <div class="form-group">
                        <label for="env_doc_cuerpo">Mensaje</label>
                        <textarea class="form-control" id="env_doc_cuerpo" rows="5" placeholder="Texto que verá el destinatario (adicional al pie de referencia CRM)."></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="env_doc_adjuntar" checked>
                        <label class="form-check-label" for="env_doc_adjuntar">Adjuntar archivo del CRM al correo</label>
                    </div>
                    <div class="small text-muted" id="env_doc_nombre_archivo"></div>
                    <input type="hidden" id="env_doc_oportunidad_id" value="">
                    <input type="hidden" id="env_doc_documento_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="env_doc_btn_enviar"><i class="fas fa-paper-plane"></i> Enviar</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php include 'components/scripts.php'; ?>

    <div class="modal fade" id="modalConversionOportunidad" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"><i class="fas fa-exchange-alt text-success"></i> Confirmar conversión a cliente</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
            <div class="modal-body" id="conversionResumenBody"><div class="text-center"><i class="fas fa-spinner fa-spin"></i> Preparando resumen...</div></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <form method="POST" action="<?= OportunidadRoutes::convertir() ?>" id="formConfirmarConversion"><input type="hidden" name="id" id="conversionOportunidadId"><button type="submit" class="btn btn-success" id="btnConfirmarConversion" disabled>Crear cliente y copiar datos</button></form>
            </div>
        </div></div>
    </div>

    <script type="application/json" id="oportunidades-dashboard-config"><?= json_encode(['puedeEnviar' => (bool)$puede_enviar_doc_oportunidad]) ?></script>
    <script src="assets/js/oportunidades-dashboard.js"></script>

</body>

</html> 
