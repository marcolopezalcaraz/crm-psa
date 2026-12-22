<!DOCTYPE html>
<html lang="es">
<?php 
$include_charts = true;
include 'components/head.php'; 
?>
<link rel="stylesheet" href="assets/css/usuario-historial.css?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/css/usuario-historial.css') ?: 1) ?>">
<body>
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include 'components/sidebar-dynamic.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include 'components/topbar-dynamic.php'; ?>
                <!-- End of Topbar -->
                
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 rb-card-title">Mi Historial - <?= htmlentities($user_name) ?></h1>
                        <a href="<?= ActividadRoutes::dashboardUsuario() ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left"></i> Volver al Dashboard
                        </a>
                    </div>
                    
                    <!-- Historial Top 5 -->
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 rb-card-title"><i class="fas fa-trophy"></i> Historial Top 5</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($historial_top5)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" width="100%" cellspacing="0">
                                                <thead>
                                                    <tr>
                                                        <th>Posición</th>
                                                        <th>Mes/Año</th>
                                                        <th>Horas</th>
                                                        <th>Fecha Registro</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($historial_top5 as $registro): ?>
                                                        <?php 
                                                        $mes_nombre = $meses[$registro['mes']];
                                                        $posicion_icon = '';
                                                        
                                                        // Iconos según la posición
                                                        if ($registro['posicion'] == 1) {
                                                            $posicion_icon = '<i class="fas fa-medal text-warning"></i> ';
                                                        } elseif ($registro['posicion'] == 2) {
                                                            $posicion_icon = '<i class="fas fa-medal text-secondary"></i> ';
                                                        } elseif ($registro['posicion'] == 3) {
                                                            $posicion_icon = '<i class="fas fa-medal text-danger"></i> ';
                                                        }
                                                        ?>
                                                        <tr>
                                                            <td><?= $posicion_icon . $registro['posicion'] . '° Lugar' ?></td>
                                                            <td><?= $mes_nombre . ' ' . $registro['anio'] ?></td>
                                                            <td><?= $registro['horas_totales'] ?> horas</td>
                                                            <td><?= date('d/m/Y H:i', strtotime($registro['fecha_registro'])) ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Aún no has estado en el top 5 de ningún mes. ¡Sigue trabajando duro!
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content Row - Métricas Históricas Personales -->
                    <div class="row">
                        <!-- Métricas Históricas Header -->
                        <div class="col-xl-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-chart-line"></i> Mis Métricas Históricas (Mes Anterior)
                                    </h6>
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#detalleMetricasPersonales" aria-expanded="false" aria-controls="detalleMetricasPersonales">
                                        <i class="fas fa-chevron-down"></i> Ver Detalle
                                    </button>
                                </div>
                                <div class="card-body">
                                    <!-- Tarjetas de Métricas con Comparativo -->
                                    <div class="row">
                                        <!-- Total Horas Card -->
                                        <div class="col-xl-4 col-md-6 mb-4">
                                            <div class="card border-left-primary shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                                Mis Horas - <?= date('M Y', strtotime($mes_anterior . '-01')) ?></div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?= number_format($total_horas_anterior, 0) ?>
                                                            </div>
                                                            <?php if ($total_horas_anterior_anterior > 0): ?>
                                                            <div class="text-xs text-muted">
                                                                <?php 
                                                                $icono = $variacion_horas >= 0 ? '📈' : '📉';
                                                                $color = $variacion_horas >= 0 ? 'text-success' : 'text-danger';
                                                                ?>
                                                                <span class="<?= $color ?>"><?= $icono ?> <?= $variacion_horas >= 0 ? '+' : '' ?><?= $variacion_horas ?>%</span> vs mes anterior
                                                            </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Total Actividades Card -->
                                        <div class="col-xl-4 col-md-6 mb-4">
                                            <div class="card border-left-success shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                                Mis Actividades - <?= date('M Y', strtotime($mes_anterior . '-01')) ?></div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?= number_format($total_actividades_anterior, 0) ?>
                                                            </div>
                                                            <?php if ($total_actividades_anterior_anterior > 0): ?>
                                                            <div class="text-xs text-muted">
                                                                <?php 
                                                                $icono = $variacion_actividades >= 0 ? '📈' : '📉';
                                                                $color = $variacion_actividades >= 0 ? 'text-success' : 'text-danger';
                                                                ?>
                                                                <span class="<?= $color ?>"><?= $icono ?> <?= $variacion_actividades >= 0 ? '+' : '' ?><?= $variacion_actividades ?>%</span> vs mes anterior
                                                            </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Total Clientes Card -->
                                        <div class="col-xl-4 col-md-6 mb-4">
                                            <div class="card border-left-info shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                                Mis Clientes - <?= date('M Y', strtotime($mes_anterior . '-01')) ?></div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?= number_format($total_clientes_anterior, 0) ?>
                                                            </div>
                                                            <?php if ($total_clientes_anterior_anterior > 0): ?>
                                                            <div class="text-xs text-muted">
                                                                <?php 
                                                                $icono = $variacion_clientes >= 0 ? '📈' : '📉';
                                                                $color = $variacion_clientes >= 0 ? 'text-success' : 'text-danger';
                                                                ?>
                                                                <span class="<?= $color ?>"><?= $icono ?> <?= $variacion_clientes >= 0 ? '+' : '' ?><?= $variacion_clientes ?>%</span> vs mes anterior
                                                            </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Sección Expandible con Detalles -->
                                    <div class="collapse" id="detalleMetricasPersonales">
                                        <div class="row">
                                            <!-- Comparativo Mes Anterior vs Anterior al Anterior -->
                                            <div class="col-xl-6">
                                                <div class="card shadow mb-4">
                                                    <div class="card-header py-3">
                                                        <h6 class="m-0 font-weight-bold text-primary">Comparativo Mensual Personal</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <?php if ($total_horas_anterior_anterior > 0 || $total_actividades_anterior_anterior > 0 || $total_clientes_anterior_anterior > 0): ?>
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Métrica</th>
                                                                        <th><?= date('M Y', strtotime($mes_anterior . '-01')) ?></th>
                                                                        <th><?= date('M Y', strtotime($mes_anterior_anterior . '-01')) ?></th>
                                                                        <th>Variación</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td><strong>Horas</strong></td>
                                                                        <td><?= number_format($total_horas_anterior, 0) ?></td>
                                                                        <td><?= number_format($total_horas_anterior_anterior, 0) ?></td>
                                                                        <td>
                                                                            <?php 
                                                                            $icono = $variacion_horas >= 0 ? '📈' : '📉';
                                                                            $color = $variacion_horas >= 0 ? 'text-success' : 'text-danger';
                                                                            ?>
                                                                            <span class="<?= $color ?>"><?= $icono ?> <?= $variacion_horas >= 0 ? '+' : '' ?><?= $variacion_horas ?>%</span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Actividades</strong></td>
                                                                        <td><?= number_format($total_actividades_anterior, 0) ?></td>
                                                                        <td><?= number_format($total_actividades_anterior_anterior, 0) ?></td>
                                                                        <td>
                                                                            <?php 
                                                                            $icono = $variacion_actividades >= 0 ? '📈' : '📉';
                                                                            $color = $variacion_actividades >= 0 ? 'text-success' : 'text-danger';
                                                                            ?>
                                                                            <span class="<?= $color ?>"><?= $icono ?> <?= $variacion_actividades >= 0 ? '+' : '' ?><?= $variacion_actividades ?>%</span>
                                                                        </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><strong>Clientes</strong></td>
                                                                        <td><?= number_format($total_clientes_anterior, 0) ?></td>
                                                                        <td><?= number_format($total_clientes_anterior_anterior, 0) ?></td>
                                                                        <td>
                                                                            <?php 
                                                                            $icono = $variacion_clientes >= 0 ? '📈' : '📉';
                                                                            $color = $variacion_clientes >= 0 ? 'text-success' : 'text-danger';
                                                                            ?>
                                                                            <span class="<?= $color ?>"><?= $icono ?> <?= $variacion_clientes >= 0 ? '+' : '' ?><?= $variacion_clientes ?>%</span>
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <?php else: ?>
                                                        <div class="alert alert-info">
                                                            <i class="fas fa-info-circle"></i> No hay datos suficientes para mostrar comparativos.
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gráfico de Tendencias Personales -->
                                            <div class="col-xl-6">
                                                <div class="card shadow mb-4">
                                                    <div class="card-header py-3">
                                                        <h6 class="m-0 font-weight-bold text-primary">Mis Tendencias (Últimos 6 Meses)</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <canvas id="tendenciasPersonalesChart" style="height:300px;max-height:300px;"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 🎯 HISTORIAL DE METAS MENSUALES -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-bullseye"></i> Mi Historial de Metas Mensuales
                                    </h6>
                                    <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#detalleMetasHistoricas" aria-expanded="false" aria-controls="detalleMetasHistoricas">
                                        <i class="fas fa-chevron-down"></i> Ver Detalle
                                    </button>
                                </div>
                                <div class="card-body">
                                    
                                    <?php if (!empty($metas_historicas)): ?>
                                    <!-- Resumen de Metas -->
                                    <div class="row mb-4">
                                        <div class="col-xl-3 col-md-6 mb-4">
                                            <div class="card border-left-success shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                                Metas Alcanzadas
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?= count(array_filter($metas_historicas, function($m) { return $m['meta_alcanzada']; })) ?>
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                de <?= count($metas_historicas) ?> meses
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-trophy fa-2x text-success"></i>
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
                                                                Promedio Cobertura
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?php
                                                                $promedio_cobertura = array_sum(array_column($metas_historicas, 'porcentaje_cobertura')) / count($metas_historicas);
                                                                echo round($promedio_cobertura, 1) . '%';
                                                                ?>
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                Últimos 6 meses
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-chart-line fa-2x text-warning"></i>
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
                                                                Mejor Mes
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?php
                                                                $mejor_mes = array_reduce($metas_historicas, function($carry, $item) {
                                                                    return (!$carry || $item['porcentaje_cobertura'] > $carry['porcentaje_cobertura']) ? $item : $carry;
                                                                });
                                                                echo $mejor_mes ? round($mejor_mes['porcentaje_cobertura'], 1) . '%' : 'N/A';
                                                                ?>
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                <?= $mejor_mes ? $meses[$mejor_mes['mes']] . ' ' . $mejor_mes['anio'] : 'N/A' ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-star fa-2x text-info"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-md-6 mb-4">
                                            <div class="card border-left-primary shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                                Total Horas Extra
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?php
                                                                $total_horas_extra = array_sum(array_column($metas_historicas, 'horas_extra'));
                                                                echo number_format($total_horas_extra, 1) . 'h';
                                                                ?>
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                Acumulado histórico
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-plus-circle fa-2x text-primary"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Sección Expandible con Detalles -->
                                    <div class="collapse" id="detalleMetasHistoricas">
                                        <div class="row">
                                            <!-- Tabla de Metas Históricas -->
                                            <div class="col-xl-8">
                                                <div class="card shadow mb-4">
                                                    <div class="card-header py-3">
                                                        <h6 class="m-0 font-weight-bold text-primary">Detalle de Metas por Mes</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered">
                                                                <thead class="thead-light">
                                                                    <tr>
                                                                        <th>Mes/Año</th>
                                                                        <th>Meta</th>
                                                                        <th>Alcanzadas</th>
                                                                        <th>Cobertura</th>
                                                                        <th>Estado</th>
                                                                        <th>Horas Extra</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($metas_historicas as $meta): ?>
                                                                    <tr class="<?= $meta['meta_alcanzada'] ? 'table-success' : 'table-light' ?>">
                                                                        <td>
                                                                            <strong><?= $meses[$meta['mes']] . ' ' . $meta['anio'] ?></strong>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?= number_format($meta['meta_mensual'], 1) ?>h
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?= number_format($meta['horas_alcanzadas'], 1) ?>h
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <span class="badge badge-<?= $meta['porcentaje_cobertura'] >= 100 ? 'success' : 'warning' ?>">
                                                                                <?= $meta['porcentaje_cobertura'] ?>%
                                                                            </span>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?php if ($meta['meta_alcanzada']): ?>
                                                                                <span class="badge badge-success">✅ Alcanzada</span>
                                                                            <?php else: ?>
                                                                                <span class="badge badge-danger">⚠️ No Alcanzada</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="text-center">
                                                                            <?php if ($meta['meta_alcanzada']): ?>
                                                                                <span class="text-success">+<?= number_format($meta['horas_extra'], 1) ?>h</span>
                                                                            <?php else: ?>
                                                                                <span class="text-danger">-<?= number_format($meta['horas_faltantes'], 1) ?>h</span>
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
                                            
                                            <!-- Gráfico de Tendencias de Metas -->
                                            <div class="col-xl-4">
                                                <div class="card shadow mb-4">
                                                    <div class="card-header py-3">
                                                        <h6 class="m-0 font-weight-bold text-primary">Tendencia de Metas</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <canvas id="tendenciasMetasChart" style="height:300px;max-height:300px;"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Aún no hay datos de metas mensuales. Los datos se generan automáticamente al final de cada mes.
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filtro de Mes -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">
                                <i class="fas fa-filter"></i> Filtro de Mes
                            </h6>
                        </div>
                        <div class="card-body">
                            <form class="form-inline" method="get">
                                <div class="form-group mr-3">
                                    <label for="mes" class="mr-2 font-weight-bold">Mes:</label>
                                    <input type="month" class="form-control" name="mes" id="mes" value="<?= htmlentities($mes_actual) ?>">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                                <a href="<?= ActividadRoutes::historial() ?>" class="btn btn-secondary ml-2">
                                    <i class="fas fa-times"></i> Limpiar
                                </a>
                                <button type="button" class="btn btn-danger ml-2" id="exportarHistorialPdf">
                                    <i class="fas fa-file-pdf"></i> Exportar historial
                                </button>
                                <small class="text-muted ml-3">
                                    <i class="fas fa-info-circle"></i> Nota: Los datos del mes actual están disponibles en tiempo real en tu dashboard. Selecciona meses anteriores para ver datos históricos completos.
                                </small>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Content Row - Datos Filtrados por Mes -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-calendar-alt"></i> Mis Datos del Mes: <?= date('F Y', strtotime($mes_actual . '-01')) ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Calendario mensual de registros -->
                                     <div class="card shadow mb-4">
                                         <div class="card-header py-3">
                                             <h6 class="m-0 font-weight-bold text-primary">Calendario de registros — <?= date('F Y', strtotime($mes_actual . '-01')) ?></h6>
                                         </div>
                                        <div class="card-body">
                                            <div id="historialCalendarioRegistros" class="user-month-calendar" aria-live="polite"></div>
                                            <div id="historialCalendarioStats" class="user-calendar-stats mt-3"></div>
                                        </div>
                                    </div>
                                    
                                    <!-- Cards de Horas Normales y Extras -->
                                    <div class="row mb-4">
                                        <div class="col-xl-4 col-lg-6 mb-4">
                                            <div class="card border-left-success shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                                Horas Normales
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?= number_format($horas_normales, 1) ?>h
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                Hasta las 17:30
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-clock fa-2x text-success"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-6 mb-4">
                                            <div class="card border-left-danger shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                                Horas Extras
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?= number_format($horas_extras, 1) ?>h
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                Después de las 17:31
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-clock fa-2x text-danger"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-6 mb-4">
                                            <div class="card border-left-warning shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                                Meta Mensual
                                                            </div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                <?php
                                                                // Calcular meta mensual
                                                                $mes_num = (int)substr($mes_actual, 5, 2);
                                                                $anio_num = (int)substr($mes_actual, 0, 4);
                                                                
                                                                // Datos preparados por el controlador
                                                                
                                                                if ($historial_metas) {
                                                                    $meta_mensual = $historial_metas['meta_mensual'];
                                                                    $horas_alcanzadas = $historial_metas['horas_alcanzadas'];
                                                                    $meta_alcanzada = $historial_metas['meta_alcanzada'];
                                                                    $porcentaje_cobertura = $historial_metas['porcentaje_cobertura'];
                                                                    
                                                                    echo number_format($meta_mensual, 1) . 'h';
                                                                } else {
                                                                    // Calcular meta desde registros si no hay historial
                                                                    $total_horas_mes = $horas_normales + $horas_extras;
                                                                    echo number_format($total_horas_mes, 1) . 'h';
                                                                }
                                                                ?>
                                                            </div>
                                                            <div class="text-xs text-muted">
                                                                <?php if ($historial_metas): ?>
                                                                    <?= $meta_alcanzada ? '✅ Meta alcanzada' : '⚠️ Meta no alcanzada' ?>
                                                                <?php else: ?>
                                                                    Horas trabajadas
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-bullseye fa-2x text-warning"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- 🎯 SECCIÓN DE METAS MENSUALES -->
                                    <?php if ($historial_metas): ?>
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 font-weight-bold text-primary">
                                                <i class="fas fa-bullseye"></i> Meta Mensual de Horas - <?= date('F Y', strtotime($mes_actual . '-01')) ?>
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-xl-8">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead class="thead-light">
                                                                <tr>
                                                                    <th>Concepto</th>
                                                                    <th>Valor</th>
                                                                    <th>Estado</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>Meta Mensual</strong></td>
                                                                    <td class="text-center font-weight-bold text-primary">
                                                                        <?= number_format($meta_mensual, 1) ?>h
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-primary">Objetivo</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Horas Alcanzadas</strong></td>
                                                                    <td class="text-center font-weight-bold text-success">
                                                                        <?= number_format($horas_alcanzadas, 1) ?>h
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-success">Real</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Días Laborales del Mes</strong></td>
                                                                    <td class="text-center font-weight-bold text-info">
                                                                        <?= $historial_metas['dias_habiles_mes'] ?> días
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-info">Base</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Días con Registro</strong></td>
                                                                    <td class="text-center font-weight-bold text-purple">
                                                                        <?= $historial_metas['dias_con_registro'] ?> días
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-secondary">Registrado</span>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td><strong>Porcentaje de Cobertura</strong></td>
                                                                    <td class="text-center font-weight-bold text-warning">
                                                                        <?= $porcentaje_cobertura ?>%
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-warning">Cobertura</span>
                                                                    </td>
                                                                </tr>
                                                                <?php if ($meta_alcanzada): ?>
                                                                <tr class="table-success">
                                                                    <td><strong>🎉 ¡META ALCANZADA!</strong></td>
                                                                    <td class="text-center font-weight-bold text-success">
                                                                        +<?= number_format($historial_metas['horas_extra'], 1) ?>h extra
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-success">¡Éxito!</span>
                                                                    </td>
                                                                </tr>
                                                                <?php else: ?>
                                                                <tr class="table-danger">
                                                                    <td><strong>⚠️ Meta No Alcanzada</strong></td>
                                                                    <td class="text-center font-weight-bold text-danger">
                                                                        Faltan <?= number_format($historial_metas['horas_faltantes'], 1) ?>h
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <span class="badge badge-danger">Pendiente</span>
                                                                    </td>
                                                                </tr>
                                                                <?php endif; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="col-xl-4">
                                                    <div class="text-center">
                                                        <div class="mb-3">
                                                            <h5 class="text-primary">Progreso de la Meta</h5>
                                                            <div class="progress" style="height: 25px;">
                                                                <div class="progress-bar <?= $meta_alcanzada ? 'bg-success' : 'bg-warning' ?>" 
                                                                     role="progressbar" 
                                                                     style="width: <?= min(100, $porcentaje_cobertura) ?>%" 
                                                                     aria-valuenow="<?= $porcentaje_cobertura ?>" 
                                                                     aria-valuemin="0" 
                                                                     aria-valuemax="100">
                                                                    <?= $porcentaje_cobertura ?>%
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="alert <?= $meta_alcanzada ? 'alert-success' : 'alert-warning' ?>">
                                                            <h6 class="alert-heading">
                                                                <?= $meta_alcanzada ? '🎉 ¡Felicitaciones!' : '💪 ¡Tú puedes!' ?>
                                                            </h6>
                                                            <p class="mb-0">
                                                                <?php if ($meta_alcanzada): ?>
                                                                    Has superado tu meta mensual. ¡Excelente trabajo!
                                                                <?php else: ?>
                                                                    Estás a <?= number_format($historial_metas['horas_faltantes'], 1) ?> horas de alcanzar tu meta.
                                                                <?php endif; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="row">
                                        <div class="col-xl-6 col-lg-6 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 font-weight-bold text-primary">Top 5 Actividades - <?= date('F Y', strtotime($mes_actual . '-01')) ?></h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="topActividadesFiltradoChart" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 font-weight-bold text-primary">Top 5 Clientes - <?= date('F Y', strtotime($mes_actual . '-01')) ?></h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="topClientesFiltradoChart" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-xl-8 col-lg-8 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 font-weight-bold text-primary">Horas por Cliente - <?= date('F Y', strtotime($mes_actual . '-01')) ?></h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="horasClienteFiltradoChart" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 font-weight-bold text-primary">Distribución de Actividades - <?= date('F Y', strtotime($mes_actual . '-01')) ?></h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="actividadesTipoFiltradoChart" style="height:500px;max-height:500px;"></canvas>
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

    <!-- Scripts -->
    <?php include 'components/scripts.php'; ?>

    <script type="application/json" id="usuario-historial-config"><?= json_encode([
        'tendencias' => $tendencias_6_meses,
        'diasSinRegistros' => array_values($dias_sin_registros),
        'totalDias' => $dias_mes,
        'diasInfo' => $dias_info,
        'mesActual' => $mes_actual,
        'fechaHoy' => date('Y-m-d'),
        'tieneHistorial' => isset($historial_mes) && (bool)$historial_mes,
        'topActividades' => $top_actividades_historial ?? [],
        'topClientes' => $top_clientes_historial ?? [],
        'horasPorCliente' => $horas_por_cliente_historial ?? [],
        'actividadesPorTipo' => $actividades_por_tipo_historial ?? [],
        'metasHistoricas' => $metas_historicas ?? [],
        'metaSeleccionada' => $historial_metas ?? null,
        'historialTop5' => $historial_top5 ?? [],
        'usuarioNombre' => $user_name,
        'mesEtiqueta' => ($meses[(int) substr($mes_actual, 5, 2)] ?? $mes_actual).' '.substr($mes_actual, 0, 4),
        'metricasHistoricas' => [
            'mesAnterior' => $mes_anterior,
            'mesPrevio' => $mes_anterior_anterior,
            'actual' => ['horas' => $total_horas_anterior, 'actividades' => $total_actividades_anterior, 'clientes' => $total_clientes_anterior],
            'previo' => ['horas' => $total_horas_anterior_anterior, 'actividades' => $total_actividades_anterior_anterior, 'clientes' => $total_clientes_anterior_anterior],
            'variacion' => ['horas' => $variacion_horas, 'actividades' => $variacion_actividades, 'clientes' => $variacion_clientes],
        ],
        'resumenMes' => ['horasNormales' => $horas_normales, 'horasExtras' => $horas_extras],
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script src="assets/lib/pdfmake/pdfmake.min.js"></script>
    <script src="assets/lib/pdfmake/vfs_fonts.js"></script>
    <script src="assets/js/actividades-usuario-historial.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/actividades-usuario-historial.js') ?: 1) ?>"></script>

</body>
</html>
