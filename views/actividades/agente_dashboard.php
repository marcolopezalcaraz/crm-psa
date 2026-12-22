<!DOCTYPE html>
<html lang="es">

<?php include 'components/head.php'; ?>

<body id="page-top">
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include 'components/sidebar-dynamic.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include 'components/topbar-dynamic.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard Supervisor - Global</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total de Clientes Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Clientes Activos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_clientes ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actividades del Mes Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Actividades del Mes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $actividades_mes ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Horas Trabajadas Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Horas del Mes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= $total_horas_mes ?>h <?= $total_minutos_mes ?>m
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Promedio Horas por Usuario Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Promedio Horas/Usuario</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php 
                                                $promedio = $usuarios_activos > 0 ? round($total_horas_mes / $usuarios_activos, 1) : 0;
                                                echo $promedio . 'h';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                                         <!-- Content Row - Alertas Críticas -->
                     <div class="row">
                         <!-- Usuarios Inactivos Hoy Card -->
                         <div class="col-xl-4 col-md-6 mb-4">
                             <div class="card border-left-danger shadow h-100 py-2">
                                 <div class="card-body">
                                     <div class="row no-gutters align-items-center">
                                         <div class="col mr-2">
                                             <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                 Usuarios Sin Reportar Hoy</div>
                                             <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_inactivos_hoy ?></div>
                                         </div>
                                         <div class="col-auto">
                                             <i class="fas fa-exclamation-triangle fa-2x text-gray-300" id="alertIcon"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <!-- Usuarios Inactivos 7 Días Card -->
                         <div class="col-xl-4 col-md-6 mb-4">
                             <div class="card border-left-warning shadow h-100 py-2">
                                 <div class="card-body">
                                     <div class="row no-gutters align-items-center">
                                         <div class="col mr-2">
                                             <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                 Sin Reportar Últimos 7 Días</div>
                                             <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_inactivos_7dias ?></div>
                                         </div>
                                         <div class="col-auto">
                                             <i class="fas fa-clock fa-2x text-gray-300"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>

                         <!-- Usuarios Inactivos Semana Card -->
                         <div class="col-xl-4 col-md-6 mb-4">
                             <div class="card border-left-info shadow h-100 py-2">
                                 <div class="card-body">
                                     <div class="row no-gutters align-items-center">
                                         <div class="col mr-2">
                                             <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                 Sin Reportar Esta Semana</div>
                                             <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_inactivos_semana ?></div>
                                         </div>
                                         <div class="col-auto">
                                             <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>

                     <!-- Content Row - Detalle de Alertas Críticas -->
                     <div class="row">
                         <div class="col-xl-12">
                             <div class="card shadow mb-4">
                                 <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                     <h6 class="m-0 font-weight-bold text-danger">
                                         <i class="fas fa-exclamation-triangle"></i> Detalle de Usuarios Sin Reportar
                                     </h6>
                                     <button class="btn btn-sm btn-outline-danger" type="button" data-toggle="collapse" data-target="#detalleInactivos" aria-expanded="false" aria-controls="detalleInactivos">
                                         <i class="fas fa-chevron-down"></i> Ver Detalle
                                     </button>
                                 </div>
                                 <div class="collapse" id="detalleInactivos">
                                     <div class="card-body">
                                         <!-- Usuarios sin reportar hoy -->
                                         <?php if ($total_inactivos_hoy > 0): ?>
                                         <div class="mb-4">
                                             <h6 class="font-weight-bold text-danger">
                                                 <i class="fas fa-exclamation-triangle"></i> Sin reportar hoy (<?= $total_inactivos_hoy ?>)
                                             </h6>
                                             <div class="table-responsive">
                                                 <table class="table table-sm table-bordered">
                                                     <thead class="table-danger">
                                                         <tr>
                                                             <th>Usuario</th>
                                                             <th>Email</th>
                                                             <th>Estado</th>
                                                         </tr>
                                                     </thead>
                                                     <tbody>
                                                         <?php foreach ($usuarios_inactivos_hoy as $usuario): ?>
                                                         <tr>
                                                             <td><i class="fas fa-user text-danger"></i> <?= htmlentities($usuario['name']) ?></td>
                                                             <td><?= htmlentities($usuario['email']) ?></td>
                                                             <td><span class="badge badge-danger">Sin actividad hoy</span></td>
                                                         </tr>
                                                         <?php endforeach; ?>
                                                     </tbody>
                                                 </table>
                                             </div>
                                         </div>
                                         <?php endif; ?>

                                         <!-- Usuarios sin reportar últimos 7 días -->
                                         <?php if ($total_inactivos_7dias > 0): ?>
                                         <div class="mb-4">
                                             <h6 class="font-weight-bold text-warning">
                                                 <i class="fas fa-clock"></i> Sin reportar últimos 7 días (<?= $total_inactivos_7dias ?>)
                                             </h6>
                                             <div class="table-responsive">
                                                 <table class="table table-sm table-bordered">
                                                     <thead class="table-warning">
                                                         <tr>
                                                             <th>Usuario</th>
                                                             <th>Email</th>
                                                             <th>Estado</th>
                                                         </tr>
                                                     </thead>
                                                     <tbody>
                                                         <?php foreach ($usuarios_inactivos_7dias as $usuario): ?>
                                                         <tr>
                                                             <td><i class="fas fa-user text-warning"></i> <?= htmlentities($usuario['name']) ?></td>
                                                             <td><?= htmlentities($usuario['email']) ?></td>
                                                             <td><span class="badge badge-warning">Inactivo 7+ días</span></td>
                                                         </tr>
                                                         <?php endforeach; ?>
                                                     </tbody>
                                                 </table>
                                             </div>
                                         </div>
                                         <?php endif; ?>

                                         <!-- Usuarios sin reportar esta semana -->
                                         <?php if ($total_inactivos_semana > 0): ?>
                                         <div class="mb-4">
                                             <h6 class="font-weight-bold text-info">
                                                 <i class="fas fa-calendar-week"></i> Sin reportar esta semana (<?= $total_inactivos_semana ?>)
                                             </h6>
                                             <div class="table-responsive">
                                                 <table class="table table-sm table-bordered">
                                                     <thead class="table-info">
                                                         <tr>
                                                             <th>Usuario</th>
                                                             <th>Email</th>
                                                             <th>Estado</th>
                                                         </tr>
                                                     </thead>
                                                     <tbody>
                                                         <?php foreach ($usuarios_inactivos_semana as $usuario): ?>
                                                         <tr>
                                                             <td><i class="fas fa-user text-info"></i> <?= htmlentities($usuario['name']) ?></td>
                                                             <td><?= htmlentities($usuario['email']) ?></td>
                                                             <td><span class="badge badge-info">Sin actividad semanal</span></td>
                                                         </tr>
                                                         <?php endforeach; ?>
                                                     </tbody>
                                                 </table>
                                             </div>
                                         </div>
                                         <?php endif; ?>

                                         <?php if ($total_inactivos_hoy == 0 && $total_inactivos_7dias == 0 && $total_inactivos_semana == 0): ?>
                                         <div class="text-center text-success">
                                             <i class="fas fa-check-circle fa-3x mb-3"></i>
                                             <h5>¡Excelente! Todos los usuarios están activos</h5>
                                             <p class="text-muted">No hay usuarios inactivos en ningún período</p>
                                         </div>
                                         <?php endif; ?>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>

                     <!-- Content Row - Métricas Globales -->
                     <div class="row">
                         <!-- Métricas Globales Header -->
                         <div class="col-xl-12">
                             <div class="card shadow mb-4">
                                 <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                     <h6 class="m-0 font-weight-bold text-primary">
                                         <i class="fas fa-chart-line"></i> Métricas Históricas del Sistema (Mes Anterior)
                                     </h6>
                                     <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#detalleMetricasGlobales" aria-expanded="false" aria-controls="detalleMetricasGlobales">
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
                                                                 Total Horas - <?= date('M Y', strtotime($mes_anterior . '-01')) ?></div>
                                                             <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                 <?= $metricas_anterior ? number_format($metricas_anterior['total_horas_mes'], 0) : '0' ?>
                                                             </div>
                                                             <?php if ($metricas_anterior && $metricas_anterior_anterior): ?>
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
                                                                 Total Actividades - <?= date('M Y', strtotime($mes_anterior . '-01')) ?></div>
                                                             <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                 <?= $metricas_anterior ? number_format($metricas_anterior['total_actividades_mes'], 0) : '0' ?>
                                                             </div>
                                                             <?php if ($metricas_anterior && $metricas_anterior_anterior): ?>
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
                                                                 Clientes Únicos - <?= date('M Y', strtotime($mes_anterior . '-01')) ?></div>
                                                             <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                 <?= $metricas_anterior ? number_format($metricas_anterior['total_clientes_mes'], 0) : '0' ?>
                                                             </div>
                                                             <?php if ($metricas_anterior && $metricas_anterior_anterior): ?>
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
                                     <div class="collapse" id="detalleMetricasGlobales">
                                         <div class="row">
                                             <!-- Comparativo Mes Actual vs Anterior -->
                                             <div class="col-xl-6">
                                                 <div class="card shadow mb-4">
                                                     <div class="card-header py-3">
                                                         <h6 class="m-0 font-weight-bold text-primary">Comparativo Mensual</h6>
                                                     </div>
                                                     <div class="card-body">
                                                         <?php if ($metricas_anterior && $metricas_anterior_anterior): ?>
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
                                                                         <td><?= number_format($metricas_anterior['total_horas_mes'], 0) ?></td>
                                                                         <td><?= number_format($metricas_anterior_anterior['total_horas_mes'], 0) ?></td>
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
                                                                         <td><?= number_format($metricas_anterior['total_actividades_mes'], 0) ?></td>
                                                                         <td><?= number_format($metricas_anterior_anterior['total_actividades_mes'], 0) ?></td>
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
                                                                         <td><?= number_format($metricas_anterior['total_clientes_mes'], 0) ?></td>
                                                                         <td><?= number_format($metricas_anterior_anterior['total_clientes_mes'], 0) ?></td>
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

                                             <!-- Gráfico de Tendencias -->
                                             <div class="col-xl-6">
                                                 <div class="card shadow mb-4">
                                                     <div class="card-header py-3">
                                                         <h6 class="m-0 font-weight-bold text-primary">Tendencias (Últimos 6 Meses)</h6>
                                                     </div>
                                                     <div class="card-body">
                                                         <canvas id="tendenciasChart" style="height:300px;max-height:300px;"></canvas>
                                                     </div>
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Actividades por Departamento Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Actividades por Departamento</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="departamentosChart" style="height:300px;max-height:300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Top 5 Usuarios Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Top 5 Usuarios por Horas</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="usuariosChart" style="height:300px;max-height:300px;"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Horas por Cliente Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Horas por Cliente</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="horasClienteChart" style="height:300px;max-height:300px;"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Actividades por Tipo Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Actividades por Tipo</h6>
                                </div>
                                <div class="card-body">
                                    <canvas id="tiposChart" style="height:300px;max-height:300px;"></canvas>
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

    <!-- CSS para animación de parpadeo -->
    <link rel="stylesheet" href="assets/css/actividades-agente-dashboard.css">

    <!-- Charts JavaScript -->
    <script id="actividadesAgenteDatos" type="application/json"><?=json_encode(['departamentos'=>$actividades_por_departamento,'usuarios'=>$top_usuarios,'tipos'=>$actividades_por_tipo,'clientes'=>$horas_por_cliente,'tendencias'=>$tendencias_6_meses,'totalInactivosHoy'=>(int)$total_inactivos_hoy],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP)?></script>
<script src="assets/js/actividades-agente-dashboard.js"></script>
</body>
</html> 
