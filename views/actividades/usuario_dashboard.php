<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<link rel="stylesheet" href="assets/css/actividades-usuario-dashboard.css?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/css/actividades-usuario-dashboard.css') ?: 1) ?>">
<link rel="stylesheet" href="assets/css/actividad-toast.css">
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column"><div id="content">
        <?php include 'components/topbar-dynamic.php'; ?>
        <div class="container-fluid">
            <div class="page-hero mb-4">
                <div class="page-hero__icon">
                    <img class="page-hero__avatar js-user-profile-image" src="<?=htmlspecialchars($profile_photo_url,ENT_QUOTES,'UTF-8')?>" alt="Foto de perfil" onerror="this.onerror=null;this.src='img/undraw_profile.svg';">
                </div>
                <div class="page-hero__copy">
                    <h1 class="page-hero__title">Dashboard de <?=htmlentities($user_name)?></h1>
                    <p class="page-hero__description">Resumen personal de actividades, horas registradas y desempeño mensual.</p>
                </div>
                <div class="page-hero__actions">
                    <a href="<?=ActividadRoutes::historial()?>" class="page-hero__action page-hero__action--secondary"><i class="fas fa-history"></i> Mi historial</a>
                    <a href="<?=ActividadRoutes::registrar()?>" data-toggle="modal" data-target="#modalRegistroUnificado" class="btn-registro-unificado page-hero__action page-hero__action--primary"><i class="fas fa-plus"></i> Registrar actividad</a>
                </div>
            </div>

            <?php if($top5_racha >= $top5_premio_objetivo): ?>
            <div class="row"><div class="col-xl-6 col-lg-8 mb-4"><div class="card shadow mb-4 top5-award-card"><div class="card-body"><div class="d-flex align-items-center justify-content-between"><div class="d-flex align-items-center"><div class="top5-award-icon mr-3"><i class="fas fa-award"></i></div><div><h5 class="mb-1">Premio Top 5</h5><small>Reconocimiento por consistencia mensual</small></div></div><span class="badge top5-award-badge">Desbloqueado</span></div><div class="mt-3 d-flex align-items-center"><i class="fas fa-trophy mr-2"></i><span>Lograste una racha de <?=$top5_racha?> meses en el Top 5. ¡Felicitaciones!</span></div></div></div></div></div>
            <?php endif; ?>

            <div class="row"><div class="col-xl-12 mb-4"><div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 rb-card-title"><i class="far fa-calendar-alt mr-2"></i>Calendario de registros — <?=date('F Y',strtotime($mes_actual.'-01'))?></h6></div><div class="card-body"><div id="calendarioRegistros" class="user-month-calendar" aria-label="Calendario mensual de registros"></div><div id="diasSinRegistrosStats" class="mt-3"></div></div></div></div></div>
            <div class="row">
                <div class="col-xl-6 col-lg-6 mb-4"><div class="card shadow mb-4 h-100"><div class="card-header py-3"><h6 class="m-0 rb-card-title">Top 5 actividades que más realiza - <?=date('F Y',strtotime($mes_actual.'-01'))?></h6></div><div class="card-body"><div class="chart-user-ranking"><canvas id="topActividadesChart"></canvas></div></div></div></div>
                <div class="col-xl-6 col-lg-6 mb-4"><div class="card shadow mb-4 h-100"><div class="card-header py-3"><h6 class="m-0 rb-card-title">Top 5 clientes que más atiende - <?=date('F Y',strtotime($mes_actual.'-01'))?></h6></div><div class="card-body"><div class="chart-user-ranking"><canvas id="topClientesChart"></canvas></div></div></div></div>
            </div>
            <div class="row">
                <div class="col-xl-8 col-lg-8 mb-4"><div class="card shadow mb-4 h-100"><div class="card-header py-3"><h6 class="m-0 rb-card-title">Horas dedicadas a cada cliente - <?=date('F Y',strtotime($mes_actual.'-01'))?></h6></div><div class="card-body"><div class="chart-user-hours"><canvas id="horasClienteChart"></canvas></div></div></div></div>
                <div class="col-xl-4 col-lg-4 mb-4"><div class="card shadow mb-4 h-100"><div class="card-header py-3"><h6 class="m-0 rb-card-title">Distribución de actividades por tipo - <?=date('F Y',strtotime($mes_actual.'-01'))?></h6></div><div class="card-body"><div class="chart-user-doughnut"><canvas id="actividadesTipoChart"></canvas></div></div></div></div>
            </div>
        </div>
    </div><?php include 'components/footer.php'; ?></div>
</div>
<?php include 'components/modals.php'; ?>
<?php include 'components/scripts.php'; ?>
<script id="actividadesUsuarioDatos" type="application/json"><?=json_encode(['topActividades'=>$top_actividades,'topClientes'=>$top_clientes,'horasCliente'=>$horas_por_cliente,'actividadesTipo'=>$actividades_por_tipo,'diasSinRegistros'=>array_values($dias_sin_registros),'totalDias'=>$dias_mes,'diasInfo'=>$dias_info,'mesActual'=>$mes_actual,'fechaHoy'=>date('Y-m-d')],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP)?></script>
<script src="assets/js/actividades-usuario-graficos.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/actividades-usuario-graficos.js') ?: 1) ?>"></script>
<?php include 'components/actividad-toast.php'; ?>
</body>
</html>
