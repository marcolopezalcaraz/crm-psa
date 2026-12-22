<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body>
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        <div id="content-wrapper">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>
                
                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="dashboard-hero mb-4">
                        <div class="dashboard-hero-icon" aria-hidden="true">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="dashboard-hero-copy">
                            <h1>Panel de Gestión Integral</h1>
                            <p>Panorama comercial, contractual y operativo en un solo lugar.</p>
                        </div>
                        <div class="dashboard-hero-meta">
                            <div class="dashboard-hero-badge">
                                <i class="fas fa-chart-pie" aria-hidden="true"></i>
                                Resumen ejecutivo
                            </div>
                        </div>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($error) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Content Row - Métricas Principales -->
                    <div class="row">

                        <!-- Total de Clientes -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card dashboard-primary-card dashboard-primary-card--blue shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold dashboard-primary-card__label text-uppercase mb-1">
                                                Clientes Activos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $formatear_entero($total_clientes) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x dashboard-primary-card__icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total de Prospectos -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card dashboard-primary-card dashboard-primary-card--steel shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold dashboard-primary-card__label text-uppercase mb-1">
                                                Prospectos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $formatear_entero($prospectos_activos) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-plus fa-2x dashboard-primary-card__icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total de Oportunidades -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card dashboard-primary-card dashboard-primary-card--navy shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold dashboard-primary-card__label text-uppercase mb-1">
                                                Oportunidades</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $formatear_entero($total_oportunidades) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-bullseye fa-2x dashboard-primary-card__icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Pipeline -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card dashboard-primary-card dashboard-primary-card--slate shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold dashboard-primary-card__label text-uppercase mb-1">
                                                Valor Pipeline</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $formatear_pyg($valor_pipeline) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x dashboard-primary-card__icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Contratos en PYG -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card dashboard-primary-card dashboard-primary-card--blue shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold dashboard-primary-card__label text-uppercase mb-1">
                                                Contratos PYG</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $formatear_pyg($valor_contratos_pyg) ?></div>
                                            <div class="text-xs text-muted mb-1"><?= $formatear_entero($cantidad_contratos_pyg) ?> contratos</div>
                                            <small class="text-muted">Guaraníes</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-coins fa-2x dashboard-primary-card__icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Valor Contratos en USD -->
                        <div class="col-xl-2 col-md-4 mb-4">
                            <div class="card dashboard-primary-card dashboard-primary-card--steel shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold dashboard-primary-card__label text-uppercase mb-1">
                                                Contratos USD</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $formatear_usd($valor_contratos_usd) ?></div>
                                            <div class="text-xs text-muted mb-1"><?= $formatear_entero($cantidad_contratos_usd) ?> contratos</div>
                                            <small class="text-muted">Dólares</small>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x dashboard-primary-card__icon"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>

                    <!-- Gráficos comerciales principales -->
                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Pipeline de Oportunidades</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="pipelineChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Contratos por Estado</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="contratosEstadoChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen operativo de contratos -->
                    <div class="mb-3 mt-2">
                        <div>
                            <h2 class="h5 mb-1 text-gray-800"><i class="fas fa-tasks text-russell-blue mr-2"></i>Resumen operativo de contratos</h2>
                            <p class="small text-muted mb-0">Ejecuciones, tareas y consumo de horas de los contratos vigentes.</p>
                        </div>
                    </div>

                    <?php if ($dashboard_operativo['operacion_disponible']): ?>
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="ejecuciones_en_progreso">
                                <div class="card dashboard-operational-card dashboard-operational-card--normal shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Ejecuciones en progreso</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= $formatear_entero($dashboard_operativo['ejecuciones']['en_progreso']) ?></div></div><div class="col-auto"><i class="dashboard-operational-card__icon fas fa-play-circle fa-2x"></i></div></div></div></div>
                            </button>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="ejecuciones_pausadas">
                                <div class="card dashboard-operational-card dashboard-operational-card--warning shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Ejecuciones pausadas</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= $formatear_entero($dashboard_operativo['ejecuciones']['pausadas']) ?></div></div><div class="col-auto"><i class="dashboard-operational-card__icon fas fa-pause-circle fa-2x"></i></div></div></div></div>
                            </button>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="tareas_activas">
                                <div class="card dashboard-operational-card dashboard-operational-card--normal shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Tareas activas</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= $formatear_entero($dashboard_operativo['tareas']['activas']) ?></div></div><div class="col-auto"><i class="dashboard-operational-card__icon fas fa-clipboard-list fa-2x"></i></div></div></div></div>
                            </button>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="tareas_vencidas">
                                <div class="card dashboard-operational-card dashboard-operational-card--danger shadow h-100 py-2"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Tareas vencidas</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= $formatear_entero($dashboard_operativo['tareas']['vencidas']) ?></div></div><div class="col-auto"><i class="dashboard-operational-card__icon fas fa-exclamation-circle fa-2x"></i></div></div></div></div>
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4"><button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="horas_presupuestadas"><div class="card dashboard-operational-card dashboard-operational-card--normal shadow h-100 py-2"><div class="card-body"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Horas presupuestadas</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= number_format($dashboard_operativo['horas']['presupuestadas'], 1, ',', '.') ?> h</div><small class="text-muted">Contratos vigentes</small></div></div></button></div>
                        <div class="col-xl-3 col-md-6 mb-4"><button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="horas_reales"><div class="card dashboard-operational-card dashboard-operational-card--normal shadow h-100 py-2"><div class="card-body"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Horas reales cargadas</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= number_format($dashboard_operativo['horas']['reales'], 1, ',', '.') ?> h</div><small class="text-muted">Que computan al contrato</small></div></div></button></div>
                        <div class="col-xl-3 col-md-6 mb-4"><button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="contratos_excedidos"><div class="card dashboard-operational-card dashboard-operational-card--danger shadow h-100 py-2"><div class="card-body"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Contratos excedidos</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= $formatear_entero($dashboard_operativo['horas']['contratos_excedidos']) ?></div><small class="text-muted">Superaron las horas previstas</small></div></div></button></div>
                        <div class="col-xl-3 col-md-6 mb-4"><button type="button" class="dashboard-kpi-link" data-toggle="modal" data-target="#dashboardOperationalModal" data-dashboard-detail="tareas_completadas_mes"><div class="card dashboard-operational-card dashboard-operational-card--normal shadow h-100 py-2"><div class="card-body"><div class="dashboard-operational-card__title text-xs font-weight-bold text-uppercase mb-1">Tareas completadas este mes</div><div class="dashboard-operational-card__value h4 mb-0 font-weight-bold"><?= $formatear_entero($dashboard_operativo['tareas']['completadas_mes']) ?></div><small class="text-muted">Avance contractual registrado</small></div></div></button></div>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-secondary"><i class="fas fa-database mr-1"></i> Las métricas operativas estarán disponibles después de aplicar las migraciones de planificación contractual.</div>
                    <?php endif; ?>

                    <!-- Resumen económico y cotizador -->
                    <div class="row">
                        <div class="col-xl-6 mb-4">
                            <div class="card shadow h-100 dashboard-summary-card">
                                <div class="card-header py-3 d-flex align-items-center justify-content-between"><h6 class="m-0 font-weight-bold text-russell-blue"><i class="fas fa-chart-line mr-1"></i> Situación económica contractual</h6><a href="<?= ContratoEconomicoRoutes::administracion() ?>" class="btn btn-sm btn-outline-primary">Abrir control económico</a></div>
                                <div class="card-body">
                                    <?php if ($dashboard_operativo['economia_disponible']): ?>
                                    <div class="row text-center dashboard-summary-card__metrics">
                                        <div class="col-sm-6 mb-3"><small class="text-muted d-block">Valor comparable</small><strong class="text-russell-blue"><?= $formatear_pyg($dashboard_operativo['economia']['ingreso_comparable_pyg']) ?></strong></div>
                                        <div class="col-sm-6 mb-3"><small class="text-muted d-block">Costo conocido</small><strong class="text-danger"><?= $formatear_pyg($dashboard_operativo['economia']['costo_conocido_pyg']) ?></strong></div>
                                        <div class="col-sm-6 mb-3"><small class="text-muted d-block">Margen estimado</small><strong class="text-success"><?= $formatear_pyg($dashboard_operativo['economia']['margen_estimado_pyg']) ?></strong></div>
                                        <div class="col-sm-6 mb-3"><small class="text-muted d-block">Margen sobre contratos</small><strong class="<?= ($dashboard_operativo['economia']['margen_porcentaje'] ?? 0) < 25 ? 'text-danger' : 'text-success' ?>"><?= $dashboard_operativo['economia']['margen_porcentaje'] !== null ? number_format($dashboard_operativo['economia']['margen_porcentaje'], 1, ',', '.').'%' : '—' ?></strong></div>
                                    </div>
                                    <div class="alert <?= $dashboard_operativo['economia']['horas_sin_costo'] > 0 ? 'alert-warning' : 'alert-success' ?> small mb-0"><i class="fas <?= $dashboard_operativo['economia']['horas_sin_costo'] > 0 ? 'fa-exclamation-triangle' : 'fa-check-circle' ?> mr-1"></i><?php if ($dashboard_operativo['economia']['horas_sin_costo'] > 0): ?><?= number_format($dashboard_operativo['economia']['horas_sin_costo'], 1, ',', '.') ?> h todavía no tienen costo interno vigente; el resultado es provisional.<?php else: ?>Todas las horas cargadas tienen un costo interno identificable.<?php endif; ?></div>
                                    <?php else: ?>
                                    <div class="alert alert-secondary mb-0">Las métricas económicas estarán disponibles después de instalar el esquema de control económico.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 mb-4">
                            <div class="card shadow h-100 dashboard-summary-card">
                                <div class="card-header py-3 d-flex align-items-center justify-content-between"><h6 class="m-0 font-weight-bold text-russell-purple"><i class="fas fa-calculator mr-1"></i> Cotizador — mes actual</h6><a href="<?= CotizadorRoutes::dashboard() ?>" class="btn btn-sm btn-outline-primary">Abrir cotizador</a></div>
                                <div class="card-body">
                                    <?php if ($dashboard_operativo['cotizador_disponible']): ?>
                                    <div class="row text-center dashboard-summary-card__metrics">
                                        <div class="col-6 mb-3"><small class="text-muted d-block">Cotizaciones</small><div class="h4 font-weight-bold text-russell-purple"><?= $formatear_entero($dashboard_operativo['cotizador']['cantidad_mes']) ?></div></div>
                                        <div class="col-6 mb-3"><small class="text-muted d-block">Total con IVA</small><div class="font-weight-bold text-russell-blue"><?= $formatear_pyg($dashboard_operativo['cotizador']['total_mes_pyg']) ?></div></div>
                                        <div class="col-6"><small class="text-muted d-block">Margen promedio</small><strong class="<?= ($dashboard_operativo['cotizador']['margen_promedio'] ?? 0) < 25 ? 'text-danger' : 'text-success' ?>"><?= $dashboard_operativo['cotizador']['margen_promedio'] !== null ? number_format($dashboard_operativo['cotizador']['margen_promedio'], 1, ',', '.').'%' : '—' ?></strong></div>
                                        <div class="col-6"><small class="text-muted d-block">Requieren revisión</small><strong class="<?= $dashboard_operativo['cotizador']['margen_bajo'] > 0 ? 'text-danger' : 'text-success' ?>"><?= $formatear_entero($dashboard_operativo['cotizador']['margen_bajo']) ?></strong></div>
                                    </div>
                                    <?php else: ?>
                                    <div class="alert alert-secondary mb-0">El resumen aparecerá cuando esté instalada la tabla del cotizador.</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row - Alertas y Tareas Pendientes -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">
                                        <i class="fas fa-exclamation-triangle"></i> Alertas y Tareas
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <?php if (array_sum($alertas) == 0): ?>
                                        <div class="text-center text-success">
                                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                                            <p>¡Todo está al día!</p>
                                        </div>
                                    <?php else: ?>
                                        <?php if ($alertas['contratos_vencer'] > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--warning alert-sm">
                                                <i class="fas fa-clock"></i> 
                                                <strong><?= $alertas['contratos_vencer'] ?></strong> contratos vencen esta semana
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($alertas['prospectos_sin_contacto'] > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--warning alert-sm">
                                                <i class="fas fa-phone"></i> 
                                                <strong><?= $alertas['prospectos_sin_contacto'] ?></strong> prospectos sin contacto en 7 días
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($alertas['oportunidades_estancadas'] > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm">
                                                <i class="fas fa-pause"></i> 
                                                <strong><?= $alertas['oportunidades_estancadas'] ?></strong> oportunidades requieren seguimiento
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($alertas['propuestas_vencidas'] > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm mb-2">
                                                <i class="fas fa-file-invoice"></i>
                                        <a href="<?=OportunidadRoutes::propuestas()?>" class="alert-link font-weight-bold">
                                                    <strong><?= (int) $alertas['propuestas_vencidas'] ?></strong> propuesta(s) con cierre estimado vencido
                                                </a>
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($alertas['propuestas_por_vencer'] > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--warning alert-sm mb-2">
                                                <i class="fas fa-hourglass-half"></i>
                                        <a href="<?=OportunidadRoutes::propuestas()?>#seccion-por-vencer" class="alert-link font-weight-bold">
                                                    <strong><?= (int) $alertas['propuestas_por_vencer'] ?></strong> propuesta(s) vencen en los próximos 7 días
                                                </a>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (($alertas['ejecuciones_pausadas'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--warning alert-sm mb-2"><i class="fas fa-pause-circle"></i> <a href="<?= ContratoRoutes::asignaciones() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['ejecuciones_pausadas'] ?></strong> ejecución(es) permanecen pausadas</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['ejecuciones_por_vencer'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--info alert-sm mb-2"><i class="fas fa-calendar-times"></i> <a href="<?= ContratoRoutes::asignaciones() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['ejecuciones_por_vencer'] ?></strong> ejecución(es) finalizan en los próximos 7 días</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['tareas_contractuales_vencidas'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm mb-2"><i class="fas fa-clipboard-check"></i> <a href="<?= ContratoRoutes::asignaciones() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['tareas_contractuales_vencidas'] ?></strong> tarea(s) contractuales están vencidas</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['tareas_sin_responsable'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm mb-2"><i class="fas fa-user-times"></i> <a href="<?= ContratoRoutes::asignaciones() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['tareas_sin_responsable'] ?></strong> tarea(s) no tienen responsable asignado</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['contratos_horas_excedidas'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm mb-2"><i class="fas fa-stopwatch"></i> <a href="<?= ContratoRoutes::asignaciones() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['contratos_horas_excedidas'] ?></strong> contrato(s) superaron sus horas presupuestadas</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['contratos_sin_costo'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--warning alert-sm mb-2"><i class="fas fa-coins"></i> <a href="<?= ContratoEconomicoRoutes::administracion() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['contratos_sin_costo'] ?></strong> contrato(s) tienen horas sin costo interno vigente</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['contratos_bajo_margen'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm mb-2"><i class="fas fa-chart-line"></i> <a href="<?= ContratoEconomicoRoutes::administracion() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['contratos_bajo_margen'] ?></strong> contrato(s) tienen margen conocido inferior al 25%</a></div>
                                        <?php endif; ?>

                                        <?php if (($alertas['cotizaciones_margen_bajo'] ?? 0) > 0): ?>
                                            <div class="alert dashboard-executive-alert dashboard-executive-alert--danger alert-sm mb-2"><i class="fas fa-calculator"></i> <a href="<?= CotizadorRoutes::dashboard() ?>" class="alert-link font-weight-bold"><strong><?= (int) $alertas['cotizaciones_margen_bajo'] ?></strong> cotización(es) del mes requieren revisión de margen</a></div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row - Gráficos Adicionales -->
                    <div class="row">
                        <!-- Distribución de Contratos por Moneda -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Distribución por Moneda</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="contratosMonedaChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Resumen de Valores por Moneda -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Resumen de Valores</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="h4 text-success mb-0"><?= $formatear_pyg($valor_contratos_pyg) ?></div>
                                            <small class="text-muted">Total PYG</small>
                                        </div>
                                        <div class="col-6">
                                            <div class="h4 text-info mb-0"><?= $formatear_usd($valor_contratos_usd) ?></div>
                                            <small class="text-muted">Total USD</small>
                                        </div>
                                    </div>
                                    <div class="alert alert-light border small mt-3 mb-0">
                                        <i class="fas fa-info-circle text-primary mr-1"></i>
                                        Los importes se mantienen separados por moneda. No se aplica un tipo de cambio general fijo.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row - Top Datos -->
                    <div class="row">

                        <!-- Top Clientes -->
                        <div class="col-xl-4 col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Últimos Clientes</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($top_clientes)): ?>
                                        <p class="text-muted text-center">No hay clientes registrados</p>
                                    <?php else: ?>
                                        <?php foreach ($top_clientes as $cliente): ?>
                                            <div class="mb-3">
                                                <div>
                                                    <h6 class="mb-0 dashboard-client-name"><?= htmlentities($cliente['nombre']) ?></h6>
                                                    <small class="text-muted"><?= htmlentities($cliente['ruc']) ?></small>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Top Prospectos -->
                        <div class="col-xl-4 col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Top Prospectos por Valor</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($top_prospectos)): ?>
                                        <p class="text-muted text-center">No hay prospectos registrados</p>
                                    <?php else: ?>
                                        <?php foreach ($top_prospectos as $prospecto): ?>
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0"><?= htmlentities($prospecto['nombre']) ?></h6>
                                                    <span class="badge badge-<?= getEstadoColor($prospecto['estado'] ?? '') ?> dashboard-status-badge dashboard-prospect-status">
                                                        <?= htmlentities($prospecto['estado'] ?: 'Sin especificar') ?>
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="text-right">
                                                        <div class="font-weight-bold"><?= $formatear_pyg($prospecto['valor_estimado']) ?></div>
                                                        <small class="text-muted"><?= $prospecto['probabilidad_conversion'] ?>% probabilidad</small>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Top Contratos -->
                        <div class="col-xl-4 col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">Top Contratos por Valor</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($top_contratos)): ?>
                                        <p class="text-muted text-center">No hay contratos registrados</p>
                                    <?php else: ?>
                                        <?php foreach ($top_contratos as $contrato): ?>
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0"><?= htmlentities($contrato['titulo']) ?></h6>
                                                    <div class="dashboard-contract-meta">
                                                        <span class="badge badge-<?= getEstadoColor($contrato['estado']) ?> dashboard-status-badge">
                                                            <?= htmlentities($contrato['estado']) ?>
                                                        </span>
                                                        <span class="dashboard-contract-client">
                                                            <?= htmlentities($contrato['cliente_nombre'] ?: 'Cliente sin especificar') ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="text-right">
                                                        <div class="font-weight-bold"><?= strtoupper((string)($contrato['moneda'] ?? 'PYG')) === 'USD' ? $formatear_usd($contrato['valor_contratado']) : $formatear_pyg($contrato['valor_contratado']) ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row - Actividad Reciente -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-russell-blue">
                                        <i class="fas fa-history"></i> Actividad Reciente
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($actividad_reciente)): ?>
                                        <div class="text-center text-muted">
                                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                                            <p>No hay actividad reciente</p>
                                        </div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Tipo</th>
                                                        <th>Nombre</th>
                                                        <th>Acción</th>
                                                        <th>Fecha</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($actividad_reciente, 0, 8) as $actividad): ?>
                                                        <tr>
                                                            <td>
                                                                <span class="badge badge-<?= $actividad['tipo'] == 'cliente' ? 'russell-blue' : ($actividad['tipo'] == 'prospecto' ? 'russell-aqua' : ($actividad['tipo'] == 'contrato' ? 'russell-orange' : 'info')) ?>">
                                                                    <?= ucfirst($actividad['tipo']) ?>
                                                                </span>
                                                            </td>
                                                            <td><?= htmlentities($actividad['nombre']) ?></td>
                                                            <td><?= htmlentities($actividad['accion']) ?></td>
                                                            <td><small><?= date('d/m H:i', strtotime($actividad['fecha'])) ?></small></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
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

    <div class="modal fade" id="dashboardOperationalModal" tabindex="-1" role="dialog" aria-labelledby="dashboardOperationalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title text-russell-blue" id="dashboardOperationalModalLabel"><i class="fas fa-list-ul mr-2"></i><span id="dashboardOperationalTitle">Detalle operativo</span></h5>
                        <small class="text-muted" id="dashboardOperationalSummary"></small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="list-group list-group-flush" id="dashboardOperationalList"></div>
                    <div class="text-center text-muted py-4 d-none" id="dashboardOperationalEmpty"><i class="fas fa-check-circle fa-2x mb-2 text-success"></i><p class="mb-0">No hay registros para mostrar.</p></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button></div>
            </div>
        </div>
    </div>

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

    <!-- Modal para Detalles del Cliente -->
    <div class="modal fade" id="clienteDetalleModal" tabindex="-1" role="dialog" aria-labelledby="clienteDetalleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clienteDetalleModalLabel">
                        <i class="fas fa-user"></i> Detalles del Cliente
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="clienteDetalleContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        <p class="mt-2">Cargando información del cliente...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <a href="#" class="btn btn-primary" id="btnEditarCliente">
                        <i class="fas fa-edit"></i> Editar Cliente
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Detalles del Prospecto -->
    <div class="modal fade" id="prospectoDetalleModal" tabindex="-1" role="dialog" aria-labelledby="prospectoDetalleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="prospectoDetalleModalLabel">
                        <i class="fas fa-user-plus"></i> Detalles del Prospecto
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="prospectoDetalleContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        <p class="mt-2">Cargando información del prospecto...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <a href="#" class="btn btn-primary" id="btnEditarProspecto">
                        <i class="fas fa-edit"></i> Editar Prospecto
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Detalles del Contrato -->
    <div class="modal fade" id="contratoDetalleModal" tabindex="-1" role="dialog" aria-labelledby="contratoDetalleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contratoDetalleModalLabel">
                        <i class="fas fa-file-contract"></i> Detalles del Contrato
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="contratoDetalleContent">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        <p class="mt-2">Cargando información del contrato...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <a href="#" class="btn btn-primary" id="btnEditarContrato">
                        <i class="fas fa-edit"></i> Editar Contrato
                    </a>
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

    <!-- Chart.js -->
    <script src="assets/lib/chartjs/chart.umd.min.js"></script>
    <script src="assets/js/common-charts.js"></script>

    <!-- Charts -->
    <script type="application/json" id="dashboard-admin-data"><?= json_encode([
    'pipeline'=>['labels'=>array_map(static fn($fila)=>trim((string)($fila['etapa']??''))?:'Sin especificar',$oportunidades_por_etapa),'values'=>array_map('intval',array_column($oportunidades_por_etapa,'cantidad'))],
    'monedas'=>['labels'=>array_map(static function($fila){$moneda=strtoupper(trim((string)($fila['moneda']??'')));return $moneda==='PYG'?'Guaraníes':($moneda==='USD'?'Dólares':'Sin especificar');},$contratos_por_moneda),'values'=>array_map('intval',array_column($contratos_por_moneda,'cantidad'))],
    'estados'=>['labels'=>array_map(static fn($fila)=>trim((string)($fila['estado']??''))?:'Sin especificar',$contratos_por_estado),'values'=>array_map('intval',array_column($contratos_por_estado,'cantidad'))],
], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?></script>
    <script type="application/json" id="dashboard-operational-data"><?= json_encode($dashboard_operativo['detalles'], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?></script>
    <script src="assets/js/dashboard-admin-charts.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/dashboard-admin-charts.js') ?: 1) ?>"></script>
    <script src="assets/js/dashboard-admin-operational.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/dashboard-admin-operational.js') ?: 1) ?>"></script>

    <link rel="stylesheet" href="assets/css/dashboard-admin.css?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/css/dashboard-admin.css') ?: 1) ?>">

    <!-- Funciones para cargar detalles -->
    <script src="assets/js/dashboard-admin.js"></script>

</body>

</html>
