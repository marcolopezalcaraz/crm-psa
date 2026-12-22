<!DOCTYPE html>
<html lang="es">

<?php include 'components/head.php'; ?>

<link rel="stylesheet" href="assets/css/actividades-profile.css?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/css/actividades-profile.css') ?: 1) ?>">
<link rel="stylesheet" href="assets/css/actividad-toast.css">

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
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
                    <div class="page-hero mb-4">
                        <div class="page-hero__icon">
                            <img class="page-hero__avatar js-user-profile-image" src="<?=htmlspecialchars($profile_photo_url,ENT_QUOTES,'UTF-8')?>" alt="Foto de perfil" onerror="this.onerror=null;this.src='img/undraw_profile.svg';">
                        </div>
                        <div class="page-hero__copy">
                            <h1 class="page-hero__title">Mi perfil</h1>
                            <p class="page-hero__description"><?= htmlentities($user['name']) ?> · Indicadores, historial y seguimiento de actividad.</p>
                        </div>
                        <div class="page-hero__actions">
                            <a href="<?= ActividadRoutes::calendario() ?>" class="page-hero__action page-hero__action--secondary">
                                <i class="fas fa-calendar-alt"></i> Ver calendario
                            </a>
                            <a href="<?=ActividadRoutes::registrar()?>" data-toggle="modal" data-target="#modalRegistroUnificado" class="btn-registro-unificado page-hero__action page-hero__action--primary"><i class="fas fa-plus"></i> Registrar actividad</a>
                        </div>
                    </div>

                    <!-- Mensajes de estado -->
                    <?php 
                    if (isset($_GET['error'])) {
                        $error_val = $_GET['error'];
                        switch($error_val) {
                            case 'no_autorizado':
                                $mensaje_error = 'No tienes autorización para realizar esta acción.';
                                break;
                            case 'fecha_pasada':
                                $mensaje_error = 'Solo puedes modificar actividades de la fecha actual.';
                                break;
                            case 'asignacion_completada':
                                $mensaje_error = 'La asignación está completada y sus actividades ya no pueden editarse ni eliminarse.';
                                break;
                            case 'error_db':
                                $mensaje_error = 'Error en la base de datos.';
                                break;
                            default:
                                $mensaje_error = $error_val ?: 'Ha ocurrido un error.';
                        }
                    }
                    
                    include 'components/alerts.php';
                    ?>

                    <?php 
                    // Calcular meta mensual basada en días laborales reales (8 horas por día laboral)
                    $horas_por_dia_laboral = 8;
                    $meta_mensual = $dias_habiles_mes * $horas_por_dia_laboral;
                    $horas_faltantes = $meta_mensual - $total_horas_mes_decimal;
                    ?>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl col-md-6 mb-4">
                            <div class="card <?= ($horas_faltantes < 0) ? 'border-left-success' : 'border-left-primary' ?> shadow h-100 py-2 dashboard-card card-horas custom-tooltip <?= ($horas_faltantes < 0) ? 'meta-alcanzada' : '' ?>">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Horas Trabajadas (<?= getMesEspanol() . ' ' . date('Y') ?>)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= $total_horas_mes ?>h <?= $total_minutos_mes ?>m
                                            </div>
                                            <?php if ($horas_faltantes > 0): ?>
                                                <div class="text-xs">
                                                    <span class="text-danger font-weight-bold">⏰ -<?= formatearHorasYMinutos($horas_faltantes) ?></span>
                                                </div>
                                            <?php elseif ($horas_faltantes < 0): ?>
                                                <div class="text-xs">
                                                    <span class="text-success font-weight-bold">🎯 +<?= formatearHorasYMinutos(abs($horas_faltantes)) ?></span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto">
                                            <i class="<?= ($horas_faltantes < 0) ? 'fas fa-trophy' : 'fas fa-calendar' ?> fa-2x card-icon" style="color:<?= ($horas_faltantes < 0) ? '#28a745' : '#00aed2' ?>;"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="tooltip-text">
                                    <strong>Horas Trabajadas</strong><br>
                                    Total de horas registradas este mes: <?= $total_horas_mes ?>h <?= $total_minutos_mes ?>m<br>
                                    Meta mensual: <?= $meta_mensual ?> horas (<?= $dias_habiles_mes ?> días laborales × <?= $horas_por_dia_laboral ?>h)<br>
                                    <?php if ($horas_faltantes < 0): ?>
                                        <span style="color: #51cf66;">¡Meta superada! +<?= formatearHorasYMinutos(abs($horas_faltantes)) ?></span>
                                    <?php else: ?>
                                        <span style="color: #ff6b6b;">Faltan <?= formatearHorasYMinutos($horas_faltantes) ?> para alcanzar la meta</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2 dashboard-card card-actividades custom-tooltip">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Actividades (<?= getMesEspanol() . ' ' . date('Y') ?>)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $cantidad_actividades_mes ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tasks fa-2x card-icon" style="color:#324693;"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="tooltip-text">
                                    <strong>Actividades Registradas</strong><br>
                                    Total de actividades registradas este mes: <?= $cantidad_actividades_mes ?><br>
                                    Última actividad: <?= $ultima_actividad ?><br>
                                    <span style="color: #51cf66;">Actividades completadas exitosamente</span>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2 dashboard-card card-clientes custom-tooltip">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Clientes Atendidos (<?= getMesEspanol() . ' ' . date('Y') ?>)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $cantidad_clientes_mes ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x card-icon" style="color:#945295;"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="tooltip-text">
                                    <strong>Clientes Atendidos</strong><br>
                                    Total de clientes únicos atendidos este mes: <?= $cantidad_clientes_mes ?><br>
                                    Diferentes clientes con actividades registradas<br>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Requests Card Example -->
                        <div class="col-xl col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2 dashboard-card card-dias custom-tooltip">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Días con Registro (<?= getMesEspanol() . ' ' . date('Y') ?>)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $dias_con_registro ?>/<?= $dias_habiles_mes ?></div>
                                            <?php if ($fines_semana_trabajados > 0): ?>
                                                <div class="text-xs">
                                                    <span class="text-warning font-weight-bold">🏠 +<?= $fines_semana_trabajados ?> fines de semana</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar-check fa-2x card-icon" style="color:#eb9326;"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="tooltip-text">
                                    <strong>Días con Registro</strong><br>
                                    Días laborables con actividades registradas: <?= $dias_con_registro ?><br>
                                    Días hábiles del mes: <?= $dias_habiles_mes ?> (excluyendo fines de semana y días feriados)<br>
                                    <?php 
                                    $porcentaje_dias = $dias_habiles_mes > 0 ? round(($dias_con_registro / $dias_habiles_mes) * 100, 1) : 0;
                                    ?>
                                    <span style="color: #51cf66;"><?= $porcentaje_dias ?>% de días hábiles cubiertos</span>
                                    <?php if ($fines_semana_trabajados > 0): ?>
                                        <br><span style="color: #ffc107;">🏠 <?= $fines_semana_trabajados ?> fines de semana trabajados</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Horas Extras Card Example -->
                        <div class="col-xl col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2 dashboard-card card-extras custom-tooltip">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Horas Extras (<?= getMesEspanol() . ' ' . date('Y') ?>)</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= formatearHorasYMinutos($total_horas_extras) ?>
                                            </div>
                                            <?php if ($total_horas_extras > 0): ?>
                                                <div class="text-xs">
                                                    <span class="text-danger font-weight-bold">⏰ +<?= formatearHorasYMinutos($total_horas_extras) ?></span>
                                                </div>
                                            <?php else: ?>
                                                <div class="text-xs">
                                                    <span class="text-muted font-weight-bold">📊 0h 0m</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x card-icon" style="color:#dc3545;"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="tooltip-text">
                                    <strong>Horas Extras</strong><br>
                                    Horas trabajadas después de las 17:31: <?= formatearHorasYMinutos($total_horas_extras) ?><br>
                                    Horas normales: <?= formatearHorasYMinutos($total_horas_normales) ?><br>
                                    <span style="color: #dc3545;">Actividades registradas fuera del horario laboral y fin de semana</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <!-- Información del Usuario -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Información del Usuario</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Usuario:</strong> <?= htmlentities($user['name']) ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Departamento:</strong> <?= htmlentities($user['departamento_nombre'] ?? 'No asignado') ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Cargo profesional:</strong> <?= htmlentities($user['cargo_profesional_nombre'] ?? 'No asignado') ?>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Última Actividad:</strong> <?= htmlentities($ultima_actividad) ?>
                                    </div>
                                    <?php if ($no_actividades): ?>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            No has registrado actividades para hoy (<?= $hoy ?>)
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($es_top5): ?>
                                        <div class="alert russell-top5-animated mb-2">
                                            <i class="fas fa-trophy"></i> <strong>¡Felicitaciones!</strong> Estás en el <b>Top 5</b> de usuarios con más horas cargadas este mes.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!-- Bar Chart Card -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Historial de Horas (Últimos 6 meses)</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="myBarChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Content Column -->
                        <div class="col-lg-12 mb-4">

                            <!-- Project Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Mis Actividades</h6>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">Seleccioná un período para consultar tus actividades.</p>
                                    <!-- Filtro de fecha -->
                                    <form method="GET" class="profile-filter-form row align-items-end mb-3">
                                        <?php if (isset($_GET['success'])): ?>
                                        <input type="hidden" name="success" value="<?= htmlspecialchars($_GET['success']) ?>">
                                        <?php endif; ?>
                                        <?php if (isset($_GET['message'])): ?>
                                        <input type="hidden" name="message" value="<?= htmlspecialchars($_GET['message']) ?>">
                                        <?php endif; ?>
                                        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                                            <label for="fecha_desde">Fecha Desde</label>
                                            <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="<?= htmlspecialchars($fecha_desde) ?>">
                                        </div>
                                        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                                            <label for="fecha_hasta">Fecha Hasta</label>
                                            <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="<?= htmlspecialchars($fecha_hasta) ?>">
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="profile-filter-actions">
                                                <button type="submit" class="btn btn-primary profile-filter-button">
                                                    <i class="fas fa-search"></i> Filtrar
                                                </button>
                                                <a href="<?= ActividadRoutes::perfil() ?>" class="btn btn-secondary profile-filter-button">
                                                    <i class="fas fa-times"></i> Limpiar
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="profile-filter-help"><i class="fas fa-exclamation-triangle" aria-hidden="true"></i><span>Aplicá el filtro de fechas antes de exportar o enviar el reporte.</span></div>
                                        </div>
                                    </form>

                                    <div class="profile-table-actions-heading">
                                        <span><i class="fas fa-file-export mr-1"></i>Acciones del reporte</span>
                                    </div>

                                    <!-- Tabla de Actividades -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="actividadesTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Cliente</th>
                                                    <th>Departamento</th>
                                                    <th>Tipo</th>
                                                    <th>Actividad / Tarea</th>
                                                    <th>Contrato</th>
                                                    <th>Mes</th>
                                                    <th>Ejercicio/Año</th>
                                                    <th>Hora Inicio</th>
                                                    <th>Hora Fin</th>
                                                    <th>H. Normales</th>
                                                    <th>H. Extras</th>
                                                    <th>Comentario</th>
                                                    <th>Enlace</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $total_hn_export = 0;
                                                $total_he_export = 0;
                                                foreach ($registros as $registro): 
                                                    $calculo = calcularHorasNormalesYExtrasRegistro($registro['hora_inicio'] ?? '00:00:00', $registro['hora_fin'] ?? '00:00:00', $registro['fecha_actividad']);
                                                    $hn = $calculo['horas_normales'];
                                                    $he = $calculo['horas_extras'];
                                                    $total_hn_export += $hn;
                                                    $total_he_export += $he;
                                                ?>
                                                    <tr>
                                                        <td><?= htmlentities($registro['fecha_actividad']) ?></td>
                                                        <td><?= htmlentities($registro['cliente_nombre'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['departamento_nombre'] ?? 'N/A') ?></td>
                                                        <td><?php if (!empty($registro['contrato_asignacion_id'])): ?><span class="activity-type-badge activity-type-badge--contract"><i class="fas fa-tasks"></i> Tarea contractual</span><?php else: ?><span class="activity-type-badge activity-type-badge--regular"><i class="fas fa-clipboard-list"></i> Actividad</span><?php endif; ?></td>
                                                        <td><?= htmlentities($registro['actividad_nombre'] ?? 'N/A') ?></td>
                                                        <td><?php if (!empty($registro['numero_contrato'])): ?><span class="activity-contract-code"><?= htmlentities($registro['numero_contrato']) ?></span><?php else: ?><span class="text-muted">—</span><?php endif; ?></td>
                                                        <td><?= htmlentities($registro['mes'] ?? '') ?></td>
                                                        <td><?= htmlentities($registro['ejercicio_anio'] ?? '') ?></td>
                                                        <td><?= htmlentities($registro['hora_inicio'] ?? 'N/A') ?></td>
                                                        <td><?= htmlentities($registro['hora_fin'] ?? 'N/A') ?></td>
                                                        <td><?= formatearHorasYMinutos($hn) ?></td>
                                                        <td><?= formatearHorasYMinutos($he) ?></td>
                                                        <td><?= htmlentities($registro['comentario_adicional'] ?? '') ?></td>
                                                        <td><?php if (!empty($registro['enlace'])): ?><a href="<?= htmlspecialchars($registro['enlace']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars(parse_url($registro['enlace'], PHP_URL_HOST) ?: $registro['enlace']) ?></a><?php else: ?>—<?php endif; ?></td>
                                                        <td>
                                                            <?php 
                                                            $fecha_actividad = date('Y-m-d', strtotime($registro['fecha_actividad']));
                                                            $politica_modificacion = $registro_service->puedeModificar($registro,$solo_fecha_hoy);
                                                            $puede_modificar = $politica_modificacion['permitido'];
                                                            $motivo_bloqueo = $politica_modificacion['motivo'];
                                                            ?>
                                                            <?php if ($puede_modificar): ?>
                                                             <button type="button" class="btn btn-sm btn-warning" onclick="editarActividad(<?= $registro['id'] ?>)">
                                                                 <i class="fas fa-edit"></i>
                                                             </button>
                                                            <?php else: ?>
                                                             <button class="btn btn-sm btn-secondary" disabled title="<?=htmlspecialchars($motivo_bloqueo)?>">
                                                                 <i class="fas fa-edit"></i>
                                                             </button>
                                                            <?php endif; ?>
                                                            <?php if ($puede_modificar): ?>
<form method="post" action="<?=ActividadRoutes::eliminar()?>" class="d-inline" onsubmit="return confirm('¿Estás seguro de que quieres eliminar esta actividad?')">
                                                                    <input type="hidden" name="id" value="<?=(int)$registro['id']?>">
                                                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                                </form>
                                                            <?php else: ?>
                                                                <button class="btn btn-sm btn-secondary" disabled title="<?=htmlspecialchars($motivo_bloqueo)?>">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-secondary font-weight-bold">
                                                    <td colspan="10" class="text-right">TOTAL</td>
                                                    <td><?= formatearHorasYMinutos($total_hn_export) ?></td>
                                                    <td><?= formatearHorasYMinutos($total_he_export) ?></td>
                                                    <td colspan="3"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>

                                    <!-- DataTables manejará la paginación automáticamente -->

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DEBUG: Información de días feriados (TEMPORAL - ELIMINAR EN PRODUCCIÓN) -->
                    <?php if (isset($_GET['debug']) && $_GET['debug'] === 'feriados'): ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">DEBUG: Información de Días Feriados</h6>
                                </div>
                                <div class="card-body">
                                    <h6>Días Feriados del <?= date('Y') ?>:</h6>
                                    <ul>
                                        <?php 
                                        $dias_feriados = getDiasFeriados(date('Y'));
                                        foreach ($dias_feriados as $fecha) {
                                            $nombre_dia = date('l', strtotime($fecha));
                                            echo "<li><strong>$fecha</strong> ($nombre_dia)</li>";
                                        }
                                        ?>
                                    </ul>
                                    <h6>Información del Mes Actual:</h6>
                                    <ul>
                                        <li><strong>Mes:</strong> <?= date('F Y') ?></li>
                                        <li><strong>Días hábiles (sin feriados):</strong> <?= $dias_habiles_mes ?></li>
                                        <li><strong>Meta mensual (8h × días hábiles):</strong> <?= $meta_mensual ?> horas</li>
                                        <li><strong>Días con registro:</strong> <?= $dias_con_registro ?></li>
                                        <li><strong>Fines de semana trabajados:</strong> <?= $fines_semana_trabajados ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Content Row -->
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include 'components/footer.php'; ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Modales -->
    <?php include 'components/modals.php'; ?>

    <!-- Modal Enviar Actividades por Correo -->
    <div class="modal fade" id="modalEnviarActividadesEmail" tabindex="-1" role="dialog" aria-labelledby="modalEnviarActividadesEmailLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEnviarActividadesEmailLabel">
                        <i class="fas fa-envelope text-primary"></i> Enviar actividades por correo
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
<form action="<?=ActividadRoutes::enviarEmail()?>" method="POST" id="formEnviarActividadesEmail">
                    <input type="hidden" name="fecha_desde" value="<?= htmlspecialchars($fecha_desde) ?>">
                    <input type="hidden" name="fecha_hasta" value="<?= htmlspecialchars($fecha_hasta) ?>">
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Indica el correo al que deseas enviar las actividades del <?= date('d/m/Y', strtotime($fecha_desde)) ?> al <?= date('d/m/Y', strtotime($fecha_hasta)) ?>.</p>
                        <div class="form-group">
                            <label for="email_destino_enviar">Correo electrónico (Para)</label>
                            <input type="email" name="email_destino" id="email_destino_enviar" class="form-control" value="contacto3@example.invalid" placeholder="correo@dominio.com" required>
                        </div>
                        <div class="form-group">
                            <label for="email_cc_enviar">Copia (CC) <small class="text-muted">opcional</small></label>
                            <input type="text" name="email_cc" id="email_cc_enviar" class="form-control" value="" placeholder="otro@dominio.com, otro2@empresa.com" autocomplete="off">
                            <small class="form-text text-muted">Agregá más destinatarios separados por coma. Recibirán copia del reporte.</small>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary btn-agregar-email-cc mr-2" data-email="contacto4@example.invalid">
                                    <i class="fas fa-user-plus mr-1"></i> Contacto Uno
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary btn-agregar-email-cc" data-email="contacto5@example.invalid">
                                    <i class="fas fa-user-plus mr-1"></i> Contacto Dos
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Enviar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

     <?php include __DIR__ . '/_profile_modales_edicion.php'; ?>

     <!-- Scripts -->
    <?php include 'components/scripts.php'; ?>

    <script id="actividadProfileDatos" type="application/json"><?=json_encode(['userName'=>$user['name'],'semanas'=>$semanas,'horasPorSemana'=>$horas_por_semana,'labelsMonths'=>$labels_months,'valuesActivities'=>$values_activities,'userDepartamentoId'=>$user_departamento?:null],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP)?></script>
<script src="assets/js/actividades-profile-graficos.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/actividades-profile-graficos.js') ?: 1) ?>"></script>
<script src="assets/js/actividades-profile-edicion.js"></script>
<script src="assets/js/actividades-profile-email.js"></script>

    <?php include 'components/actividad-toast.php'; ?>

</body>

</html> 
