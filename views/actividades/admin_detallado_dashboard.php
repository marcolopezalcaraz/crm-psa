<!DOCTYPE html>
<html lang="es">
<?php 
$include_charts = true;
include 'components/head.php'; 
?>
<link rel="stylesheet" href="assets/css/admin-detallado-dashboard.css">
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
                    <h1 class="h3 mb-4 rb-card-title">Métricas de Usuarios</h1>
                    
                    <!-- Filtros -->
                    <form class="form-inline mb-4" method="get">
                        <div class="form-group mr-2">
                            <select name="usuario" class="form-control">
                                <option value="">Todos los usuarios</option>
                                <?php foreach ($usuarios as $usuario): ?>
                                    <option value="<?= $usuario['id'] ?>" <?= $usuario_filtro == $usuario['id'] ? 'selected' : '' ?>>
                                        <?= htmlentities($usuario['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mr-2">
                            <input type="month" class="form-control" name="mes" value="<?= htmlentities($mes_actual) ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Filtrar</button>
                    </form>
                    <?php if (empty($historial_usuarios)): ?>
                        <div class="alert alert-info">No hay datos históricos para el filtro seleccionado.</div>
                    <?php else: ?>
                        <?php foreach ($historial_usuarios as $historial): ?>
                            <?php
                            $user_id = $historial['usuario_id'];
                            $user_name = $historial['usuario_nombre'];
                            $top_actividades = json_decode($historial['top_actividades'], true);
                            $top_clientes = json_decode($historial['top_clientes'], true);
                            $horas_por_cliente = json_decode($historial['horas_por_cliente'], true);
                            $actividades_por_tipo = json_decode($historial['actividades_por_tipo'], true);
                            $horas_normales = $historial['horas_normales'] ?? 0;
                            $horas_extras = $historial['horas_extras'] ?? 0;
                            ?>
                            <div class="card shadow mb-4 user-box">
                                <div class="card-header py-3">
                                    <h5 class="m-0 rb-card-title">Dashboard de <?= htmlentities($user_name) ?></h5>
                                </div>
                                <div class="card-body">
                                    <?php
                                    // Calcular días del mes seleccionado
                                    $primer_dia = $mes_actual . '-01';
                                    $ultimo_dia = date('Y-m-t', strtotime($primer_dia));
                                    $dias_mes = [];
                                    for ($d = 1; $d <= (int)date('t', strtotime($primer_dia)); $d++) {
                                        $dias_mes[] = sprintf('%02d', $d);
                                    }
                                    // Datos preparados por el controlador
                                    $dias_con_registros = $dias_registrados_por_usuario[(int)$user_id] ?? [];
                                    // Días sin registros
                                    $dias_sin_registros = array_diff($dias_mes, array_map(function($d){ return sprintf('%02d', $d); }, $dias_con_registros));
                                    sort($dias_sin_registros);
                                    ?>
                                    <div class="card shadow mb-4">
                                        <div class="card-header py-3">
                                            <h6 class="m-0 rb-card-title">Días sin registros (nulos) en el mes</h6>
                                        </div>
                                        <div class="card-body">
                                            <canvas id="diasNulosChart_<?= $user_id ?>" style="height:200px;max-height:200px;"></canvas>
                                        </div>
                                    </div>
                                    <script type="application/json" class="actividades-dias-config"><?= json_encode([
                                        'userId' => (int)$user_id,
                                        'diasSinRegistros' => array_values($dias_sin_registros),
                                        'totalDias' => $dias_mes,
                                    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
                                    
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
                                                                Hasta las 17:31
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
                                                                $historial_metas = $metas_por_usuario[(int)$user_id] ?? null;
                                                                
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
                                            <h6 class="m-0 rb-card-title">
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
                                                                        <span class="badge badge-secondary">Cobertura</span>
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
                                                                    <?= htmlentities($user_name) ?> ha superado su meta mensual. ¡Excelente trabajo!
                                                                <?php else: ?>
                                                                    <?= htmlentities($user_name) ?> está a <?= number_format($historial_metas['horas_faltantes'], 1) ?> horas de alcanzar su meta.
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
                                                    <h6 class="m-0 rb-card-title">Top 5 Actividades que Más Realiza</h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="topActividadesChart_<?= $user_id ?>" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 rb-card-title">Top 5 Clientes que Más Atiende</h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="topClientesChart_<?= $user_id ?>" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-8 col-lg-8 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 rb-card-title">Horas Dedicadas a Cada Cliente (Mes)</h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="horasClienteChart_<?= $user_id ?>" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 mb-4">
                                            <div class="card shadow mb-4">
                                                <div class="card-header py-3">
                                                    <h6 class="m-0 rb-card-title">Distribución de Actividades por Tipo</h6>
                                                </div>
                                                <div class="card-body">
                                                    <canvas id="actividadesTipoChart_<?= $user_id ?>" style="height:500px;max-height:500px;"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <script type="application/json" class="actividades-metricas-config"><?= json_encode([
                                        'userId' => (int)$user_id,
                                        'topActividades' => $top_actividades ?: [],
                                        'topClientes' => $top_clientes ?: [],
                                        'horasPorCliente' => $horas_por_cliente ?: [],
                                        'actividadesPorTipo' => $actividades_por_tipo ?: [],
                                    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Modals -->
    <?php include 'components/modals.php'; ?>

    <!-- Scripts -->
    <?php include 'components/scripts.php'; ?>
    <script src="assets/js/actividades-detallado-dashboard.js"></script>

</body>
</html>
